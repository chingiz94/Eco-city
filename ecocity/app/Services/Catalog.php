<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Catalog
{
    public static function directions()
    {
        return DB::table('directions')->pluck('name', 'id');
    }

    public static function events()
    {
        $seats = DB::table('registrations as r')->join('participants as p', 'p.registration_id', 'r.id')->where('r.state', 'confirmed')->selectRaw('r.event_id,count(*) occupied')->groupBy('r.event_id');
        $q = DB::table('events as e')->join('directions as d', 'd.id', 'e.direction_id')->leftJoinSub($seats, 's', 's.event_id', 'e.id')->selectRaw("e.*,d.name direction,coalesce(occupied,0) used, greatest(0,e.capacity-coalesce(occupied,0)) free, if(e.picture is null,concat('/images/event-',d.picture,'.jpg'),concat('/storage/',e.picture,'-small.webp')) image");
        if (! auth()->user()?->admin) {
            $q->where('e.state', '!=', 'draft');
        }
        if ($team = auth()->check() ? Platform::membership(auth()->id()) : null) {
            $q->selectSub(DB::table('registrations')->whereColumn('event_id', 'e.id')->where('team_id', $team->team_id)->latest('id')->limit(1)->select('state'), 'mine');
        }

        return $q;
    }

    public static function period($q, $data, $column = 'e.starts')
    {
        if (! empty($data['from'])) {
            $q->where($column, '>=', Platform::utc($data['from']));
        }
        if (! empty($data['to'])) {
            $q->where($column, '<', Platform::utc($data['to'])->addDay());
        }

        return $q;
    }

    public static function stats()
    {
        return Cache::remember('stats', 60 * config('ecocity.stats_cache_minutes'), fn () => [
            'Волонтёров' => DB::table('users')->where('admin', 0)->whereNull('blocked')->count(),
            'Активных команд' => DB::table('teams')->whereNull('ended')->count(),
            'Проведено акций' => DB::table('events')->where('state', 'done')->count(),
            'Участий в акциях' => DB::table('participants as p')->join('registrations as r', 'p.registration_id', 'r.id')->join('events as e', 'e.id', 'r.event_id')->where('e.state', 'done')->where('r.state', 'confirmed')->where('present', 1)->count(),
        ]);
    }
}
