<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminEmailMessage;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminEmailController extends Controller
{
    public function createUser(User $user): View
    {
        return view('admin.email-compose', [
            'recipient' => $user,
            'isGeneral' => false,
            'usersCount' => 1,
        ]);
    }

    public function createGeneral(): View
    {
        return view('admin.email-compose', [
            'recipient' => null,
            'isGeneral' => true,
            'usersCount' => User::query()->count(),
        ]);
    }

    public function sendToUser(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateMessage($request);
        $this->sendMessage($user, $data, false);

        return back()->with('toast', 'Email sent to '.$user->name.'.')->with('toast_type', 'success');
    }

    public function sendToAll(Request $request): RedirectResponse
    {
        $data = $this->validateMessage($request);
        $users = User::query()->get(['id', 'name', 'username', 'email']);

        foreach ($users as $user) {
            $this->sendMessage($user, $data, true);
        }

        return back()->with('toast', 'Email sent to '.$users->count().' users.')->with('toast_type', 'success');
    }

    /**
     * @return array{subject: string, body: string, signature_name: string, signature_title?: string, signature_email?: string, action_url?: string, action_text?: string}
     */
    private function validateMessage(Request $request): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:10000'],
            'signature_name' => ['required', 'string', 'max:100'],
            'signature_title' => ['nullable', 'string', 'max:100'],
            'signature_email' => ['nullable', 'email', 'max:150'],
            'action_url' => ['nullable', 'url', 'max:255'],
            'action_text' => ['nullable', 'string', 'max:80'],
        ]);
    }

    /**
     * @param  array{subject: string, body: string, signature_name: string, signature_title?: string, signature_email?: string, action_url?: string, action_text?: string}  $data
     */
    private function sendMessage(User $user, array $data, bool $isGeneral): void
    {
        Mail::to($user->email, $user->name ?: $user->username)->send(new AdminEmailMessage(
            subjectLine: $data['subject'],
            messageBody: $data['body'],
            recipientName: $isGeneral ? null : ($user->name ?: $user->username),
            isGeneral: $isGeneral,
            signatureName: $data['signature_name'],
            signatureTitle: $data['signature_title'] ?? null,
            signatureEmail: $data['signature_email'] ?? null,
            actionUrl: $data['action_url'] ?? null,
            actionText: $data['action_text'] ?? null,
            replyToAddress: $data['signature_email'] ?? null,
        ));
    }
}
