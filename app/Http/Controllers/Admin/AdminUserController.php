<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $status = in_array($status, ['active', 'suspended'], true) ? $status : 'all';
        $usersQuery = User::query()->latest();
        if ($q !== '') {
            $usersQuery->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('country', 'like', "%{$q}%");
            });
        }
        if ($status === 'active') {
            $usersQuery->where('is_active', true);
        } elseif ($status === 'suspended') {
            $usersQuery->where('is_active', false);
        }

        return view('admin.users', [
            'users' => $usersQuery->paginate(20)->withQueryString(),
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function show(User $user)
    {
        $user->load(['transactions' => fn ($q) => $q->latest()->limit(20)]);

        return view('admin.user-show', [
            'managedUser' => $user,
            'transactions' => $user->transactions,
        ]);
    }

    public function impersonate(Request $request, User $user)
    {
        if ($request->session()->has('impersonator_id')) {
            return back()
                ->with('toast', 'End your current impersonation session first.')
                ->with('toast_type', 'error');
        }

        if (! $user->is_active) {
            return back()
                ->with('toast', 'This account is deactivated and cannot be impersonated.')
                ->with('toast_type', 'error');
        }

        $adminId = $request->user()->id;
        Auth::login($user);
        $request->session()->forget('withdraw_confirmed_until');
        $request->session()->regenerate();
        $request->session()->put('impersonator_id', $adminId);

        return redirect()->route('dashboard')
            ->with('toast', 'You are now viewing the dashboard as @'.($user->username ?: $user->name).'.')
            ->with('toast_type', 'info');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'country' => ['nullable', 'string', 'max:255'],
            'account_type' => ['nullable', 'string', 'max:255'],
            'balance' => ['required', 'numeric', 'min:0'],
            'total_deposits' => ['required', 'numeric', 'min:0'],
            'total_withdrawals' => ['required', 'numeric', 'min:0'],
            'total_profit' => ['required', 'numeric', 'min:0'],
            'is_admin' => ['nullable', 'boolean'],
        ]);

        $validated['is_admin'] = $request->boolean('is_admin');

        if ($user->is_admin && ! $validated['is_admin'] && ! User::query()->where('is_admin', true)->whereKeyNot($user->id)->exists()) {
            return back()->with('toast', 'At least one admin account must remain.')->with('toast_type', 'error');
        }

        if ($request->user()->is($user) && ! $validated['is_admin']) {
            return back()->with('toast', 'You cannot remove your own admin access.')->with('toast_type', 'error');
        }

        $user->fill($validated)->save();

        return back()->with('toast', 'User account updated successfully.')->with('toast_type', 'success');
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->with('toast', 'You cannot deactivate your own account.')->with('toast_type', 'error');
        }

        $targetActive = ! $user->is_active;

        if (! $targetActive && $user->is_admin && ! User::query()->where('is_admin', true)->where('is_active', true)->whereKeyNot($user->id)->exists()) {
            return back()->with('toast', 'At least one active admin account must remain.')->with('toast_type', 'error');
        }

        $user->forceFill(['is_active' => $targetActive])->save();

        $message = $targetActive ? 'User account activated successfully.' : 'User account deactivated successfully.';

        return back()->with('toast', $message)->with('toast_type', 'success');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->with('toast', 'You cannot delete your own account.')->with('toast_type', 'error');
        }

        if ($user->is_admin && ! User::query()->where('is_admin', true)->whereKeyNot($user->id)->exists()) {
            return back()->with('toast', 'At least one admin account must remain.')->with('toast_type', 'error');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('toast', 'User account deleted successfully.')->with('toast_type', 'success');
    }

    public function storeTransaction(Request $request, User $user)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['deposit', 'withdraw', 'earnings', 'investment'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'title' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['Pending', 'Approved', 'Rejected'])],
        ]);

        try {
            DB::transaction(function () use ($validated, $user, $request) {
                $lockedUser = User::lockForUpdate()->findOrFail($user->id);
                $tx = new Transaction;
                $tx->user_id = $lockedUser->id;
                $tx->type = $validated['type'];
                $tx->title = $validated['title'];
                $tx->details = $validated['details'] ?? null;
                $tx->amount = $validated['amount'];
                $tx->status = 'Pending';
                $tx->reference = strtoupper(substr($validated['type'], 0, 3)).'-'.strtoupper(Str::random(8));
                $tx->meta = ['created_by_admin' => $request->user()->id];
                $tx->save();

                if ($validated['status'] === 'Approved') {
                    $this->applyApproved($tx, $lockedUser);
                    $meta = $tx->meta ?? [];
                    $meta['processed_at'] = now()->toDateTimeString();
                    $meta['processed_by'] = $request->user()->id;
                    $tx->meta = $meta;
                    $tx->save();
                } elseif ($validated['status'] === 'Rejected') {
                    $tx->status = 'Rejected';
                    $tx->meta = array_merge($tx->meta ?? [], ['processed_at' => now()->toDateTimeString(), 'processed_by' => $request->user()->id]);
                    $tx->save();
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('toast', $e->getMessage())->with('toast_type', 'error');
        }

        return back()->with('toast', 'Transaction saved for user.')->with('toast_type', 'success');
    }

    private function applyApproved(Transaction $transaction, User $user): void
    {
        $amount = (float) $transaction->amount;
        switch ($transaction->type) {
            case 'deposit':
                $user->balance = (float) $user->balance + $amount;
                $user->total_deposits = (float) $user->total_deposits + $amount;
                $user->save();
                $transaction->status = 'Approved';
                break;
            case 'withdraw':
                if ((float) $user->balance < $amount) {
                    throw new \RuntimeException('Insufficient user balance to approve this withdrawal.');
                }
                $user->balance = (float) $user->balance - $amount;
                $user->total_withdrawals = (float) $user->total_withdrawals + $amount;
                $user->save();
                $transaction->status = 'Approved';
                break;
            case 'investment':
                if ((float) $user->balance < $amount) {
                    throw new \RuntimeException('Insufficient user balance to approve this investment.');
                }
                $user->balance = (float) $user->balance - $amount;
                $user->save();
                $transaction->status = 'Approved';
                break;
            case 'earnings':
                $user->balance = (float) $user->balance + $amount;
                $user->total_profit = (float) $user->total_profit + $amount;
                $user->save();
                $transaction->status = 'Approved';
                break;
            default:
                $transaction->status = 'Approved';
                break;
        }
    }
}
