<?php

namespace App\Enums;

enum RequestState: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'На рассмотрении',self::Approved => 'Одобрена',self::Rejected => 'Отклонена',self::Withdrawn => 'Отозвана',self::Void => 'Аннулирована'
        };
    }

    public function next(): array
    {
        return match ($this) {
            self::Pending => [self::Approved, self::Rejected, self::Withdrawn, self::Void],self::Approved => [],self::Rejected => [],self::Withdrawn => [],self::Void => []
        };
    }
}
