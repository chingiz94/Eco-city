<?php

namespace App\Services;

use App\Mail\Letter;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ApplicationService extends Platform
{
    public function submit(array $data)
    {
        return DB::transaction(function () use ($data) {
            self::check(! DB::table('applications')->where('pending_email', $data['email'])->lockForUpdate()->exists(), 'Заявка с этим адресом уже на рассмотрении.', 'email');
            $id = DB::table('applications')->insertGetId($data);
            Journal::tell(User::whereAdmin(1)->pluck('id'), "Новая заявка волонтёра №$id");

            return $id;
        }, 3);
    }

    public function decide(int $id, array $data): string
    {
        return DB::transaction(function () use ($id, $data) {
            $a = self::lock('applications', $id);
            self::check($a->state === 'pending', __('eco.review', compact('id')));
            $result = 'Заявка рассмотрена.';
            if ($data['decision'] === 'approve') {
                self::check(! User::whereEmail($a->email)->lockForUpdate()->exists(), __('eco.email'));
                self::check(! User::wherePhone($a->phone)->lockForUpdate()->exists(), 'Телефон уже зарегистрирован.');
                $password = Str::password(12);
                $user = new User(['name' => $a->name, 'email' => $a->email, 'phone' => $a->phone, 'password' => $password]);
                $user->temporary = true;
                $user->save();
                $changes = ['state' => 'approved', 'user_id' => $user->id];
                $letter = new Letter('Заявка одобрена', "Ваш временный пароль — $password . Смените его при первом входе.");
                if ($a->team) {
                    $team = DB::table('teams')->where('active_name', Str::squish($a->team))->lockForUpdate()->first();
                    if (! $team) {
                        $result .= ' Команда не найдена.';
                    } elseif (self::members($team->id)->count() >= config('ecocity.max_team_size')) {
                        $result .= ' Команда заполнена.';
                    } else {
                        DB::table('requests')->insert(['team_id' => $team->id, 'user_id' => $user->id]);
                        Journal::tell(self::members($team->id)->where('captain', 1)->pluck('user_id'), "Заявка на вступление от $a->name");
                    }
                }
            } else {
                $changes = ['state' => 'rejected', 'reason' => $data['reason']];
                $letter = new Letter('Заявка отклонена', $data['reason']);
            }
            DB::table('applications')->where('id', $id)->update($changes);
            Journal::record('Рассмотрение заявки', 'applications', $id, ['state' => 'pending'], $changes);
            DB::afterCommit(function () use ($a, $letter) {
                Cache::forget('stats');
                Mail::to($a->email)->send($letter);
            });

            return $result;
        }, 3);
    }
}
