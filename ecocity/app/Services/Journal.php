<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class Journal
{
    public static function record(string $action, string $entity, ?int $id, $before = [], $after = []): void
    {
        $clean = fn ($data) => Arr::except((array) $data, ['password', 'remember_token', 'digest', 'token', 'password_confirmation']);
        $a = $clean($before);
        $b = $clean($after);
        $keys = array_filter(array_unique([...array_keys($a), ...array_keys($b)]), fn ($key) => ($a[$key] ?? null) != ($b[$key] ?? null));
        DB::table('audits')->insert(['user_id' => auth()->id(), 'action' => $action, 'entity' => $entity, 'object_id' => $id, 'before_data' => json_encode((object) Arr::only($a, $keys)), 'after_data' => json_encode((object) Arr::only($b, $keys)), 'ip' => request()->ip()]);
    }

    public static function tell(iterable $ids, string $message): void
    {
        foreach ($ids as $id) {
            DB::table('notices')->insert(['user_id' => $id, 'message' => $message]);
        }
    }
}
