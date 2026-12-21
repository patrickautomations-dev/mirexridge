<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function createLogin()
    {
        return view('auth.admin-login');
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = $request->input('username');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $remember = $request->boolean('remember');

        if (Auth::attempt([$field => $login, 'password' => $request->input('password'), 'is_admin' => true], $remember)) {
            $request->session()->regenerate();

            if (! $request->user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'username' => 'Your admin account has been deactivated. Please contact support.',
                ]);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        throw ValidationException::withMessages([
            'username' => 'The provided admin credentials do not match our records.',
        ]);
    }

    public function createRegister()
    {
        return view('auth.admin-register', [
            'adminExists' => User::query()->where('is_admin', true)->exists(),
        ]);
    }

    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:4', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', Password::min(8)],
        ]);

        $user = DB::transaction(function () use ($validated): User {
            $adminExists = User::query()->where('is_admin', true)->lockForUpdate()->exists();

            if ($adminExists) {
                throw ValidationException::withMessages([
                    'email' => 'An admin account has already been created. Please log in instead.',
                ]);
            }

            return User::create([
                'name' => trim($validated['first_name'].' '.$validated['last_name']),
                'username' => $validated['username'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'] ?? null,
                'account_type' => 'Administrator',
                'password' => $validated['password'],
                'is_admin' => true,
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }
}
