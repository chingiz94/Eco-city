<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoadTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $password = Hash::make('load-test-42');
            $users = [];
            for ($i = 1; $i <= 2000; $i++) {
                $users[] = ['name' => "Волонтёр Тестовый $i", 'email' => "load$i@example.test", 'phone' => '+7799'.(1000000 + $i), 'password' => $password, 'created_at' => now(), 'updated_at' => now()];
            }
            foreach (array_chunk($users, 250) as $chunk) {
                DB::table('users')->insert($chunk);
            }
            $ids = DB::table('users')->where('email', 'like', 'load%@example.test')->orderBy('id')->pluck('id');
            $teams = [];
            for ($i = 0; $i < 300; $i++) {
                $team = DB::table('teams')->insertGetId(['name' => 'Зелёный район '.($i + 1)]);
                $teams[] = $team;
                for ($j = 0; $j < 6; $j++) {
                    $members[] = ['team_id' => $team, 'user_id' => $ids[$i * 6 + $j], 'captain' => $j === 0];
                }
            }
            foreach (array_chunk($members, 250) as $chunk) {
                DB::table('memberships')->insert($chunk);
            }
            for ($i = 0; $i < 200; $i++) {
                $start = now()->addDays(40 + $i);
                $id = DB::table('events')->insertGetId(['name' => 'Субботник района '.($i + 1), 'address' => 'Астана, парк', 'description' => 'Ежедневная уборка парка. Собираем пластик и ухаживаем за саженцами.', 'state' => 'open', 'starts' => $start, 'ends' => $start->copy()->addHours(2), 'opens' => now()->subDay(), 'closes' => $start->copy()->subDay(), 'capacity' => 60, 'direction_id' => 1 + $i % 4]);
                $people = [];
                for ($k = 0; $k < 4; $k++) {
                    $index = ($i * 4 + $k) % 300;
                    $reg = DB::table('registrations')->insertGetId(['event_id' => $id, 'team_id' => $teams[$index], 'state' => 'confirmed']);
                    for ($j = 0; $j < 6; $j++) {
                        $people[] = ['registration_id' => $reg, 'user_id' => $ids[$index * 6 + $j]];
                    }
                }
                DB::table('participants')->insert($people);
            }
        });
        Cache::forget('stats');
    }
}
