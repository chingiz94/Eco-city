<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Platform
{
    public static function check($condition, string $message, string $field = 'operation'): void
    {
        if (! $condition) {
            throw ValidationException::withMessages([$field => $message]);
        }
    }

    public static function date($value, $format = 'd.m.Y H:i'): string
    {
        return Carbon::parse($value, 'UTC')->timezone(config('ecocity.timezone'))->format($format);
    }

    public static function utc($value)
    {
        return Carbon::parse($value, config('ecocity.timezone'))->utc();
    }

    public static function phone($phone)
    {
        return preg_replace('/^\+7(\d{3})(\d{3})(\d\d)(\d\d)$/', '+7 ($1) $2-$3-$4', $phone);
    }

    public static function membership($userId)
    {
        return DB::table('memberships as m')->join('teams as t', 't.id', 'm.team_id')->where('active_user', $userId)->select('m.*', 't.name')->first();
    }

    public static function members($team)
    {
        return DB::table('memberships')->where('team_id', $team)->whereNull('ended');
    }

    public static function lock(string $table, int $id)
    {
        return DB::table($table)->lockForUpdate()->find($id) ?? abort(404);
    }
}
