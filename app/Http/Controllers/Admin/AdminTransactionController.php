<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $type = strtolower((string) $request->query('type', 'all'));
        $status = strtolower((string) $request->query('status', 'all'));
        $userId = (int) $request->query('user_id', 0);
        $typeMap = ['all' => 'all', 'deposit' => 'deposit', 'withdrawal' => 'withdraw', 'withdraw' => 'withdraw', 'earnings' => 'earnings', 'earning' => 'earnings', 'investment' => 'investment'];
        $statusMap = ['all' => 'all', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'completed' => 'Completed', 'credited' => 'Credited'];

        $type = $typeMap[$type] ?? 'all';
        $status = $statusMap[$status] ?? 'all';

        $query = Transaction::with('user')->latest();
        if ($type !== 'all') {
            $query->where('type', $type);
        }
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($userId > 0) {
            $query->where('user_id', $userId);
        }

        $selectedUser = $userId > 0 ? User::find($userId) : null;

        return view('admin.requests', [
            'transactions' => $query->paginate(25)->withQueryString(),
            'type' => $type,
            'status' => $status,
            'userId' => $selectedUser?->id,
            'selectedUser' => $selectedUser,
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'type' => ['required', Rule::in(['deposit', 'withdraw', 'earnings', 'investment'])],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'title' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(['Pending', 'Approved'])],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $user = User::lockForUpdate()->findOrFail($validated['user_id']);
                $tx = new Transaction;
                $tx->user_id = $user->id;
                $tx->type = $validated['type'];
                $tx->title = $validated['title'];
                $tx->details = $validated['details'] ?? null;
                $tx->amount = $validated['amount'];
                $tx->status = 'Pending';
                $tx->reference = strtoupper(substr($validated['type'], 0, 3)).'-'.strtoupper(Str::random(8));
                $tx->meta = ['created_by_admin' => auth()->id()];
                $tx->save();

                if ($validated['status'] === 'Approved') {
                    $this->applyApproved($tx, $user);
                    $meta = $tx->meta ?? [];
                    $meta['processed_at'] = now()->toDateTimeString();
                    $meta['processed_by'] = auth()->id();
                    $tx->meta = $meta;
                    $tx->save();
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('toast', $e->getMessage())->with('toast_type', 'error');
        }

        return back()->with('toast', 'Transaction saved successfully.')->with('toast_type', 'success');
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Approved', 'Rejected'])],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($transaction->status !== 'Pending') {
            return back()->with('toast', 'Only pending requests can be updated.')->with('toast_type', 'error');
        }

        try {
            DB::transaction(function () use ($transaction, $validated) {
                $transaction->refresh();
                if ($transaction->status !== 'Pending') {
                    throw new \RuntimeException('This request has already been processed.');
                }

                $user = $transaction->user()->lockForUpdate()->firstOrFail();
                $newStatus = $validated['status'];

                if ($newStatus === 'Approved') {
                    $this->applyApproved($transaction, $user);
                } else {
                    $transaction->status = 'Rejected';
                }

                $meta = $transaction->meta ?? [];
                $meta['admin_note'] = $validated['admin_note'] ?? null;
                $meta['processed_at'] = now()->toDateTimeString();
                $meta['processed_by'] = auth()->id();
                $transaction->meta = $meta;
                $transaction->save();
            });
        } catch (\RuntimeException $e) {
            return back()->with('toast', $e->getMessage())->with('toast_type', 'error');
        }

        $label = ucfirst($transaction->type);
        $msg = $validated['status'] === 'Approved' ? "{$label} request approved." : "{$label} request rejected.";

        return back()->with('toast', $msg)->with('toast_type', $validated['status'] === 'Approved' ? 'success' : 'info');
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
