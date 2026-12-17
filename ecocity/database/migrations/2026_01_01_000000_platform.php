<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE users ADD phone varchar(12) UNIQUE, ADD admin boolean DEFAULT 0, ADD blocked varchar(500), ADD temporary boolean DEFAULT 0, ADD INDEX(name), ADD INDEX(created_at), ADD INDEX(blocked(10))');
        $tables = [
            'directions' => 'name varchar(120) unique, picture varchar(64)',
            'teams' => "name varchar(50) not null, description text, ended datetime, active_name varchar(50) generated always as (if(ended is null,trim(regexp_replace(name,'[[:space:]]+',' ')),null)) stored unique,index(ended), index(name)",
            'memberships' => 'team_id bigint unsigned not null,user_id bigint unsigned not null,captain boolean default 0,ended datetime,reason varchar(500),active_user bigint unsigned as (if(ended is null,user_id,null)) stored unique, leader bigint unsigned as (if(captain and ended is null,team_id,null)) stored unique, foreign key(team_id) references teams(id),foreign key(user_id) references users(id),index(team_id,ended)',
            'requests' => "team_id bigint unsigned not null,user_id bigint unsigned not null,state enum('pending','approved','rejected','withdrawn','void') default 'pending',comment text, pending_user bigint unsigned as (if(state='pending',user_id,null)) stored,unique(team_id,pending_user),foreign key(team_id) references teams(id),foreign key(user_id) references users(id), index(state)",
            'invites' => 'team_id bigint unsigned not null,digest char(64) unique,expires datetime,uses int default 0,quota int,revoked boolean default 0,foreign key(team_id) references teams(id)',
            'events' => "name varchar(150) not null,direction_id bigint unsigned not null,description text,address varchar(255), starts datetime not null,ends datetime not null,opens datetime not null,closes datetime not null,capacity int not null, state enum('draft','open','closed','done','cancelled') default 'draft',reason text,picture varchar(100),version int default 1,closed_deadline datetime,foreign key(direction_id) references directions(id),check(capacity>0),check(ends>starts),check(closes>=opens),index(state,starts),index(starts),index(closes),index(name),index(address)",
            'transitions' => 'event_id bigint unsigned not null,user_id bigint unsigned,previous varchar(20),state varchar(20),comment text,foreign key(event_id) references events(id) on delete cascade, foreign key(user_id) references users(id)',
            'registrations' => "team_id bigint unsigned not null,event_id bigint unsigned not null,state enum('confirmed','waiting','cancelled','excluded','aborted','expired') not null,reason text,active_team bigint unsigned as (if(state in ('confirmed','waiting'),team_id,null)) stored, unique(event_id,active_team), foreign key(team_id) references teams(id),foreign key(event_id) references events(id),index(event_id,state,created_at),index(state)",
            'participants' => 'registration_id bigint unsigned not null,user_id bigint unsigned not null,present boolean default 0,unique(registration_id,user_id),foreign key(registration_id) references registrations(id) on delete cascade,foreign key(user_id) references users(id), index(present)',
            'applications' => "name varchar(100),email varchar(255),phone varchar(12),team varchar(50),direction_id bigint unsigned,availability json,comment text,state enum('pending','approved','rejected') default 'pending',reason text,user_id bigint unsigned, pending_email varchar(255) as (if(state='pending',email,null)) stored unique,foreign key(user_id) references users(id),foreign key(direction_id) references directions(id),index(state,created_at),index(name),index(email)",
            'notices' => 'user_id bigint unsigned not null,message text,seen boolean default 0,foreign key(user_id) references users(id),index(user_id,seen,created_at)',
            'audits' => 'user_id bigint unsigned,action varchar(120),entity varchar(50),object_id bigint unsigned,before_data json,after_data json,ip varchar(45),foreign key(user_id) references users(id),index(action), index(entity),index(created_at)',
        ];
        foreach ($tables as $table => $fields) {
            DB::statement("CREATE TABLE `$table` (id bigint unsigned auto_increment primary key, created_at datetime default current_timestamp, updated_at datetime default current_timestamp on update current_timestamp,$fields) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }
    }

    public function down(): void
    {
        foreach (explode(' ', 'audits notices applications participants registrations transitions events invites requests memberships teams directions') as $table) {
            DB::statement("DROP TABLE IF EXISTS `$table`");
        }
        DB::statement('ALTER TABLE users DROP INDEX name,DROP INDEX created_at,DROP phone,DROP admin,DROP blocked,DROP temporary');
    }
};
