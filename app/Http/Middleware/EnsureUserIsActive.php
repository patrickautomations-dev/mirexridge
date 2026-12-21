<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            $wasAdmin = $request->session()->has('impersonator_id');

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = $wasAdmin
                ? 'That account is deactivated and cannot be accessed right now.'
                : 'Your account has been deactivated. Please contact support.';

            return redirect()->route('login')->withErrors(['username' => $message]);
        }

        return $next($request);
    }
}
