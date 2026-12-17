<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

foreach (['id', 'user', 'item', 'invite', 'reg'] as $key) {
    Route::pattern($key, '[1-9][0-9]{0,17}');
}

Route::get('/', [SiteController::class, 'home']);
Route::get('/about', [SiteController::class, 'about']);
Route::get('/events', [SiteController::class, 'events']);
Route::get('/events/{id}', [SiteController::class, 'show'])->whereNumber('id');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth', ['title' => 'Вход'])->name('login');
    Route::view('/register', 'auth', ['title' => 'Регистрация']);
    Route::post('/login', [AccountController::class, 'login']);
    Route::post('/register', [AccountController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout']);
    Route::get('/profile', [AccountController::class, 'profile']);
    Route::post('/profile', [AccountController::class, 'update']);
    Route::view('/profile/password', 'auth', ['title' => 'Смена пароля']);
    Route::post('/profile/password', [AccountController::class, 'password']);
});

Route::view('/volunteer', 'volunteer');
Route::view('/volunteer/thanks', 'thanks');
Route::post('/volunteer', [ApplicationController::class, 'store'])->middleware('guest');
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::post('/applications/{id}', [ApplicationController::class, 'review'])->whereNumber('id');
});
Route::get('/sitemap.xml', function () {
    $xml = new XMLWriter;
    $xml->openMemory();
    $xml->startDocument('1.0', 'UTF-8');
    $xml->startElement('urlset');
    $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    $add = function ($path, $modified = null) use ($xml) {
        $xml->startElement('url');
        $xml->writeElement('loc', url($path));
        if ($modified) {
            $xml->writeElement('lastmod', date('c', strtotime($modified)));
        }
        $xml->endElement();
    };
    foreach (['/', '/events', '/about', '/volunteer'] as $path) {
        $add($path);
    }
    foreach (DB::table('events')->where('state', '!=', 'draft')->cursor() as $event) {
        $add('/events/'.$event->id, $event->updated_at);
    }
    $xml->endElement();
    $xml->endDocument();

    return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml']);
});

Route::middleware('auth')->prefix('teams')->controller(TeamController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/new', 'form');
    Route::post('/', 'save')->middleware('can:volunteer');
    Route::get('/{id}', 'show')->whereNumber('id');
    Route::get('/{id}/edit', 'form')->whereNumber('id');
    Route::post('/{id}', 'save')->whereNumber('id')->middleware('can:captain,id');
    Route::match(['POST', 'DELETE'], '/{id}/requests', 'apply');
    Route::post('/{id}/requests/{item}', 'review')->middleware('can:captain,id');
    Route::post('/{id}/transfer/{user}', 'transfer')->middleware('can:captain,id');
    Route::post('/{id}/remove/{user}', 'remove');
});

Route::get('/invite/{token}', [InviteController::class, 'show']);
Route::middleware('auth')->controller(InviteController::class)->group(function () {
    Route::post('/invite/{token}', 'accept');
    Route::post('/teams/{id}/invites', 'create');
    Route::post('/teams/{id}/invites/{invite}', 'revoke');
});

Route::middleware(['auth', 'can:admin'])->prefix('events')->controller(EventController::class)->group(function () {
    Route::get('/new', 'form');
    Route::get('/{id}/edit', 'form')->whereNumber('id');
    Route::post('/', 'save');
    Route::post('/{id}', 'save')->whereNumber('id');
    Route::delete('/{id}', 'delete')->whereNumber('id');
});

foreach (['status', 'attendance'] as $action) {
    Route::post('/events/{id}/'.$action, [StatusController::class, 'update'])->whereNumber('id')->middleware(['auth', 'can:admin']);
}

Route::post('/events/{id}/registrations', [RegistrationController::class, 'store'])->middleware(['auth', 'can:volunteer'])->whereNumber('id');
Route::delete('/events/{id}/registrations/{reg}', [RegistrationController::class, 'cancel'])->middleware('auth')->whereNumber(['id', 'reg']);

Route::middleware('auth')->controller(ActivityController::class)->group(function () {
    Route::get('/notifications', 'notifications');
    Route::post('/notifications/read/{id?}', 'read')->whereNumber('id');
    Route::get('/audit', 'audit')->middleware('can:admin');
});

Route::middleware(['auth', 'can:admin'])->controller(UserController::class)->group(function () {
    Route::get('/users', 'index');
    Route::get('/users/export.csv', 'index');
    Route::match(['POST', 'DELETE'], '/users/{id}/block', 'block')->whereNumber('id');
});

Route::middleware(['auth', 'can:admin'])->controller(ReportController::class)->group(function () {
    Route::get('/reports', 'index');
    Route::get('/reports/events/{id}.csv', 'show')->whereNumber('id');
    Route::get('/reports/events/{id}', 'show')->whereNumber('id');
});
