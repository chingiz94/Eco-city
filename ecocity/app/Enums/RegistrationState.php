<?php

namespace App\Enums;

enum RegistrationState: string
{
    case Confirmed = 'confirmed';
    case Waiting = 'waiting';
    case Cancelled = 'cancelled';
    case Excluded = 'excluded';
    case Aborted = 'aborted';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Confirmed => 'Подтверждена',self::Waiting => 'В листе ожидания',self::Cancelled => 'Отменена командой',self::Excluded => 'Исключена администратором',self::Aborted => 'Отменена в связи с отменой мероприятия',self::Expired => 'Не подтверждена (лист ожидания истёк)'
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::Confirmed => [self::Cancelled, self::Excluded, self::Aborted],self::Waiting => [self::Confirmed, self::Cancelled, self::Excluded, self::Aborted, self::Expired],self::Cancelled => [],self::Excluded => [],self::Aborted => [],self::Expired => []
        };
    }
}
