<?php

namespace App\Enums;

enum EventState: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Closed = 'closed';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Черновик',self::Open => 'Регистрация открыта',self::Closed => 'Регистрация закрыта',self::Done => 'Завершено',self::Cancelled => 'Отменено'
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::Draft => [self::Open, self::Cancelled],self::Open => [self::Draft, self::Closed, self::Cancelled],self::Closed => [self::Open, self::Done, self::Cancelled],self::Done => [],self::Cancelled => []
        };
    }
}
