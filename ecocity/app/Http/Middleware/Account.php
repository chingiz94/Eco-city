<?php

namespace App\Http\Middleware;

use Illuminate\Support\Facades\Auth;

class Account
{
    public function handle($request, $next)
    {
        if ($user = $request->user()) {
            if ($user->blocked !== null) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')->withErrors(['email' => __('eco.blocked')]);
            }
            if ($user->temporary && ! $request->is('profile/password', 'logout')) {
                return redirect('/profile/password');
            }
        }

        return $next($request);
    }
}
