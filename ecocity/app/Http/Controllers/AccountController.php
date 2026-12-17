<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdentityRequest;
use App\Http\Requests\SessionRequest;
use App\Models\User;
use App\Services\Journal;
use App\Services\Platform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function register(IdentityRequest $r)
    {
        Gate::authorize('guest');
        $user = User::create($r->validated());
        Auth::login($user);
        $r->session()->regenerate();
        Cache::forget('stats');
        Journal::record('Регистрация', 'users', $user->id);

        return redirect()->intended('/teams')->with('ok', 'Добро пожаловать!');
    }

    public function login(SessionRequest $r)
    {
        Gate::authorize('guest');
        $email = Str::lower($r->email);
        $key = hash('sha256', $email.'|'.$r->ip());
        Platform::check(! RateLimiter::tooManyAttempts($key, config('ecocity.login_max_attempts')), __('eco.limit', ['seconds' => RateLimiter::availableIn($key)]), 'email');
        $user = User::whereEmail($email)->first();
        if (! Auth::attempt(['email' => $email, 'password' => $r->password, 'blocked' => null], $r->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            Journal::record('Неудачный вход', 'users', $user?->id, [], ['email' => $email]);

            return back()->withInput(['email' => $email])->withErrors(['email' => __($user?->blocked && Hash::check($r->password, $user->password) ? 'eco.blocked' : 'eco.login')]);
        }
        RateLimiter::clear($key);
        $r->session()->regenerate();
        Journal::record('Вход', 'users', Auth::id());

        return $user->temporary ? redirect('/profile/password') : redirect()->intended('/')->with('ok', 'Вы вошли в систему.');
    }

    public function logout(Request $r)
    {
        Gate::authorize('account');
        Journal::record('Выход', 'users', Auth::id());
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/')->with('ok', 'Вы вышли из системы.');
    }

    public function update(IdentityRequest $r)
    {
        Gate::authorize('account');
        $user = $r->user();
        $before = $user->getAttributes();
        $user->update($r->validated());
        Journal::record('Профиль', 'users', $user->id, $before, $user->getAttributes());

        return back()->with('ok', 'Профиль сохранён.');
    }

    public function password(SessionRequest $r)
    {
        Gate::authorize('account');
        $user = $r->user();
        $user->password = $r->password;
        $user->temporary = false;
        $user->setRememberToken(Str::random(60));
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $r->session()->getId())->delete();
        $r->session()->regenerate();
        Journal::record('Смена пароля', 'users', $user->id);

        return redirect('/profile')->with('ok', 'Пароль изменён.');
    }

    public function profile(Request $r)
    {
        $team = Platform::membership($r->user()->id);
        $preferences = DB::table('applications as a')->join('directions as d', 'd.id', 'a.direction_id')->where('user_id', $r->user()->id)->first(['d.name', 'a.availability']);
        $events = DB::table('participants as p')->join('registrations as r', 'p.registration_id', 'r.id')->join('events as e', 'e.id', 'r.event_id')->where('p.user_id', $r->user()->id)->where('r.state', 'confirmed')->where(fn ($q) => $q->where('e.state', 'done')->orWhere('e.starts', '>', now()))->orderByDesc('starts')->get(['e.*', 'p.present']);

        return view('profile', compact('team', 'events', 'preferences'));
    }
}
