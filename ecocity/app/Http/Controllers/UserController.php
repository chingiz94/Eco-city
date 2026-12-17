<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockRequest;
use App\Http\Requests\FilterRequest;
use App\Services\Csv;
use App\Services\Journal;
use App\Services\Platform;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index(FilterRequest $r, UserService $service)
    {
        $q = $service->query($r->validated());
        if ($r->is('users/export.csv')) {
            Journal::record('Выгрузка', 'users', null);

            return Csv::download('users.csv', ['Имя', 'Телефон', 'Почта', 'Команда', 'Статус', 'Дата регистрации'], $q->lazy(), fn ($u) => [$u->name, Platform::phone($u->phone), $u->email, $u->team.($u->captain ? ' (Капитан)' : ''), $u->blocked ? 'Заблокирован' : 'Активен', Platform::date($u->created_at)]);
        }

        return view('users', ['items' => $q->paginate(15)->withQueryString()]);
    }

    public function block(BlockRequest $r, int $id, UserService $service)
    {
        Gate::authorize('admin');
        $service->block($id, $r->isMethod('delete') ? null : $r->validated('reason'));

        return back()->with('ok', 'Статус пользователя обновлён.');
    }
}
