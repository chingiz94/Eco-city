<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $add = fn ($table, $values) => DB::table($table)->insertGetId($values);
        $d = now('Asia/Almaty');
        $at = fn ($day, $hour = null) => $d->copy()->addDays($day)->when($hour !== null, fn ($date) => $date->setTime($hour, 0))->utc();
        foreach (['park' => 'Уборка парков и скверов', 'river' => 'Очистка берегов водоёмов', 'street' => 'Уборка городских улиц', 'greening' => 'Озеленение территорий'] as $picture => $name) {
            $add('directions', compact('name', 'picture'));
        }
        $pass = Hash::make('userpass1');
        $names = explode(',', 'Алия Омарова,Ерлан Султанов,Марат Ким,Мария Волкова,Илья Попов,Алексей Семёнов,Алина Петрова,Елена Романова,Олег Белов,Дина Алиева,Аскар Жумаев,Дарья Котова,Никита Миронов,Арман Ахметов,Иван Андреев,Тимур Муратов,Нина Ли,Диана Павлова,Ольга Соколова,Михаил Васин,Карина Власова,Андрей Орлов,Сергей Кузнецов,Дана Садыкова,Руслан Исаев,Айдана Каримова,Алихан Касымов,Жанна Нурова,Юлия Смирнова,Игорь Пак');
        foreach ([...$names, 'Администратор EcoCity', 'Второй администратор'] as $i => $name) {
            $n = $i + 1;
            $add('users', ['name' => $name, 'email' => match ($n) {
                31 => 'admin',32 => 'admin2',default => sprintf('user%02d', $n)
            }.'@ecocity.wsk', 'phone' => '+7701000'.(1000 + $n), 'password' => match ($n) {
                31 => Hash::make('adminpass'),32 => Hash::make('adminpass2'),default => $pass
            }, 'admin' => $n > 30, 'blocked' => $n === 30 ? 'Нарушение правил сообщества' : null, 'created_at' => $at(-60), 'updated_at' => $at(-40)]);
        }
        $groups = [];
        foreach ([['Зелёный патруль', 1, 5], ['Чистый берег', 6, 12], ['Эко-десант', 13, 20], ['Листопад', 21, 23], ['Городские садовники', 24, 25], ['Одиночка', 26, 26], ['Старая гвардия', 27, 27]] as [$name,$first,$last]) {
            $ended = $first === 27 ? $at(-30) : null;
            $team = $add('teams', compact('name', 'ended') + ['created_at' => $at(-45), 'description' => 'Вместе заботимся о зелёных уголках Астаны.']);
            $groups[$team] = range($first, $last);
            foreach ($groups[$team] as $u) {
                $add('memberships', ['team_id' => $team, 'user_id' => $u, 'captain' => $u === $first, 'created_at' => $at($u === 5 ? -10 : -40), 'ended' => $ended, 'reason' => $ended ? 'Команда расформирована' : null]);
            }
        }
        foreach ([[27, 4], [28, 1], [28, 3], [29, 2]] as [$u,$team]) {
            $add('requests', ['team_id' => $team, 'user_id' => $u, 'state' => $u === 29 ? 'rejected' : 'pending', 'created_at' => $at(-1), 'updated_at' => now()->subHours(2)]);
        }
        foreach ([1, 2] as $i) {
            $add('invites', ['team_id' => 2, 'digest' => hash('sha256', 'TESTINVITE000000000000000000000000000000'.$i), 'expires' => $at($i === 1 ? 3 : -1), 'quota' => 5]);
        }
        foreach ([
            ['Субботник в Центральном парке', 1, 7, 10, 14, -5, 5, 20, 'open', [1, 2], 'Центральный парк, главный вход'],
            ['Очистка берега реки Есиль', 2, 7, 13, 17, -5, 6, 15, 'open', [3], 'Набережная Есиля, мост Атырау'],
            ['Чистые улицы Старого города', 3, 12, 9, 12, -3, 10, 10, 'open', [3, 1], 'Улица Кенесары, 40'],
            ['Высадка деревьев в сквере Победы', 4, 2, 10, 15, -10, -1, 30, 'closed', [4, 5], 'Сквер Победы'],
            ['Весенняя уборка набережной', 2, -20, 10, 13, -35, -22, 25, 'done', [1, 3], 'Набережная, причал'],
            ['Эко-марафон', 3, 15, 8, 12, -10, 10, 50, 'cancelled', [2], 'Площадь Республики'],
            ['Озеленение школьного двора', 4, 30, 10, 13, 5, 25, 20, 'draft', [], 'Школа № 5'],
            ['Уборка лесопарка', 1, 25, 10, 14, 2, 20, 40, 'open', [], 'Лесопарк, западная аллея'],
        ] as [$name,$dir,$day,$start,$end,$open,$close,$capacity,$state,$teams,$address]) {
            $reason = $state === 'cancelled' ? 'Неблагоприятный прогноз погоды: штормовое предупреждение' : null;
            $id = $add('events', compact('name', 'address', 'capacity', 'state', 'reason') + ['direction_id' => $dir, 'description' => [1 => 'Соберём мусор вдоль дорожек и очистим газоны от сухих веток.', 2 => 'Пройдём вдоль воды, соберём пластик и рассортируем находки.', 3 => 'Очистим тротуары и дворы от мусора и старых объявлений.', 4 => 'Посадим саженцы и подготовим лунки для полива.'][$dir].' Инвентарь выдадим на месте. Возьмите воду и удобную обувь.', 'starts' => $at($day, $start), 'ends' => $at($day, $end), 'opens' => $at($open), 'closes' => $at($close), 'closed_deadline' => in_array($state, ['closed', 'done']) ? $at($close) : null, 'created_at' => $at(-40)]);
            $previous = 'draft';
            foreach (['open' => min(-1, $open), 'closed' => $close, 'done' => $day + 1, 'cancelled' => -1] as $next => $when) {
                if ($previous === $state) {
                    break;
                }
                if ($state === 'cancelled' && in_array($next, ['closed', 'done'])) {
                    continue;
                }
                $add('transitions', ['previous' => $previous, 'state' => $next, 'user_id' => 31, 'event_id' => $id, 'created_at' => $at($when), 'comment' => $reason && $next === 'cancelled' ? $reason : null]);
                $previous = $next;
            }
            foreach ($teams as $team) {
                $r = $add('registrations', ['team_id' => $team, 'event_id' => $id, 'state' => $id === 6 ? 'aborted' : ($id === 3 && $team === 1 ? 'waiting' : 'confirmed'), 'created_at' => $at($open + 1)]);
                foreach ($groups[$team] as $u) {
                    if (! ($id === 5 && $u === 5)) {
                        $add('participants', ['registration_id' => $r, 'user_id' => $u, 'present' => $id === 5 && $u < 19]);
                    }
                }
            }
        }
        foreach ([null, 'Листопад', 'Новые лица', null, null] as $i => $team) {
            $add('applications', ['team' => $team, 'name' => ['Анна Степанова', 'Егор Иванов', 'Зарина Ким', $names[28], 'Алиса Зуева'][$i], 'email' => ($i === 3 ? 'user29' : 'guest'.$i).'@ecocity.wsk', 'phone' => $i === 3 ? '+77010001029' : '+7702000100'.$i, 'availability' => '["Выходные дни"]', 'direction_id' => 1, 'state' => ['pending', 'pending', 'pending', 'approved', 'rejected'][$i], 'user_id' => $i === 3 ? 29 : null, 'reason' => $i === 4 ? 'Данные не подтверждены' : null]);
        }
        foreach (['Заявка на вступление в команду', 'Вы в листе ожидания', 'Регистрация в парке подтверждена'] as $i => $message) {
            $add('notices', ['message' => $message, 'seen' => $i === 2, 'user_id' => 1]);
        }
    }
}
