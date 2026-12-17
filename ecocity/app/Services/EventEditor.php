<?php

namespace App\Services;

use App\Http\Requests\EventRequest;
use Illuminate\Support\Facades\DB;

class EventEditor extends Platform
{
    public function save(EventRequest $request, ?int $id): int
    {
        $data = $request->fields();
        $picture = $request->hasFile('image') ? Pictures::save($request->file('image')) : null;
        try {
            return DB::transaction(function () use ($request, $data, $id, $picture) {
                if ($picture || $request->boolean('remove')) {
                    $data['picture'] = $picture;
                }
                if (! $id) {
                    $id = DB::table('events')->insertGetId($data);
                    Journal::record('Создание', 'events', $id, [], $data);

                    return $id;
                }
                $old = self::lock('events', $id);
                self::check($old->version === $request->integer('version'), __('eco.version'));
                $changes = array_diff_assoc($data, (array) $old);
                if (! in_array($old->state, ['draft', 'open'])) {
                    self::check(! array_intersect(['starts', 'ends', 'capacity'], array_keys($changes)), 'Нельзя изменять время проведения и лимит.');
                }
                self::check($data['capacity'] >= RegistrationService::seats($id), 'Лимит меньше числа занятых мест.', 'capacity');
                if (isset($changes['starts']) || isset($changes['ends'])) {
                    $candidate = (object) ($data + ['id' => $id]);
                    foreach (DB::table('registrations')->where('event_id', $id)->whereNotNull('active_team')->pluck('team_id') as $team) {
                        self::check(! RegistrationService::overlap($team, $candidate), 'Новые даты пересекаются с другой регистрацией команды.');
                    }
                }
                $data['version'] = $old->version + 1;
                DB::table('events')->where('id', $id)->update($data);
                if ($old->picture && array_key_exists('picture', $changes)) {
                    DB::afterCommit(fn () => Pictures::remove($old->picture));
                }
                if (array_intersect(['starts', 'ends', 'address'], array_keys($changes))) {
                    $ids = DB::table('registrations as r')->join('participants as p', 'p.registration_id', 'r.id')->where('event_id', $id)->where('state', 'confirmed')->pluck('user_id');
                    Journal::tell($ids, "Изменилось время или место мероприятия «{$old->name}». Проверьте карточку.");
                }
                if ($data['capacity'] > $old->capacity) {
                    RegistrationService::promote(self::lock('events', $id));
                }
                Journal::record('Редактирование', 'events', $id, array_intersect_key((array) $old, $data), $data);

                return $id;
            }, 5);
        } catch (\Throwable $e) {
            if ($picture) {
                Pictures::remove($picture);
            }throw $e;
        }
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $event = self::lock('events', $id);
            self::check($event->state === 'draft', 'Можно удалить только черновик.');
            DB::table('events')->where('id', $id)->delete();
            if ($event->picture) {
                DB::afterCommit(fn () => Pictures::remove($event->picture));
            }
            Journal::record('Удаление', 'events', $id, $event);
        });
    }
}
