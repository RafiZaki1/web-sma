<?php

namespace App\Enums;

enum FactCheckStatus: string
{
    case VERIFIED = 'VERIFIED';
    case FALSE = 'FALSE';
    case UNCONFIRMED = 'UNCONFIRMED';

    public function label(): string
    {
        return match ($this) {
            self::VERIFIED => 'Benar',
            self::FALSE => 'Hoaks',
            self::UNCONFIRMED => 'Belum terkonfirmasi',
        };
    }
}
