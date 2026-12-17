<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Reports
{
    private function people()
    {
        return DB::table('registrations as r')->join('participants as p', 'p.registration_id', 'r.id')->join('events as e', 'e.id', 'r.event_id')->where('r.state', 'confirmed');
    }

    public function overview(array $filters)
    {
        $seats = $this->people()->selectRaw('e.id event_key, COUNT(*) used')->groupBy('e.id');
        $overview = Catalog::period(DB::table('events as e'), $filters)->leftJoinSub($seats, 's', 's.event_key', 'e.id')->selectRaw("e.direction_id,sum(e.state='draft') drafts,sum(e.state='open') opened,sum(e.state='closed') closed,sum(e.state='done') done,sum(e.state='cancelled') cancelled,round(avg(coalesce(used,0)/e.capacity)*100,1) occupancy")->groupBy('e.direction_id');
        $people = Catalog::period($this->people(), $filters)->selectRaw("e.direction_id,count(distinct r.team_id) teams,count(distinct p.user_id) users,round(avg(if(e.state='done',p.present,null))*100,1) attendance")->groupBy('e.direction_id');
        $rows = DB::table('directions as d')->leftJoinSub($overview, 'o', 'o.direction_id', 'd.id')->leftJoinSub($people, 'v', 'v.direction_id', 'd.id')->get(['d.name', 'o.*', 'v.teams', 'v.users', 'v.attendance']);
        $top = Catalog::period($this->people(), $filters)->join('users as u', 'u.id', 'p.user_id')->where('e.state', 'done')->where('p.present', 1)->groupBy('u.id')->selectRaw('u.name,count(distinct e.id) total')->orderByDesc('total')->orderBy('u.id')->limit(10)->get();
        $events = Catalog::period(DB::table('events as e'), $filters)->latest('starts')->paginate(15)->withQueryString();

        return compact('rows', 'top', 'events');
    }

    public function event(int $id)
    {
        return $this->people()->join('users as u', 'u.id', 'p.user_id')->join('teams as t', 't.id', 'r.team_id')->where('e.id', $id)->orderBy('t.name')->orderBy('u.name')->selectRaw("t.name team,u.name,if(e.state='done',if(p.present,'Присутствовал','Отсутствовал'),'—') mark,p.present");
    }
}
