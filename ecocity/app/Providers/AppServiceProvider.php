<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Platform;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('guest', fn (?User $user) => ! $user);
        Gate::define('account', fn (User $user) => ! $user->blocked);
        Gate::define('admin', fn (User $user) => $user->admin);
        Gate::define('volunteer', fn (User $user) => ! $user->admin);
        Gate::define('captain', function (User $user, int $id) {
            $member = Platform::membership($user->id);

            return $member?->captain && $member->team_id === $id;
        });
        Paginator::defaultView('pages');
        View::composer('layout', function ($view) {
            $user = auth()->user();
            $view->with(['me' => $user, 'myTeam' => $user ? Platform::membership($user->id) : null, 'unread' => $user ? DB::table('notices')->where('user_id', $user->id)->where('seen', false)->count() : 0, 'pending' => $user?->admin ? DB::table('applications')->where('state', 'pending')->count() : 0]);
        });
    }
}
