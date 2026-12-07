<?php

namespace App\Enums;

enum LinkRisk: string
{
    case CLEAN = 'CLEAN';
    case UNVERIFIED = 'UNVERIFIED';
    case SUSPICIOUS = 'SUSPICIOUS';

    public function label(): string
    {
        return match ($this) {
            self::CLEAN => 'Tidak terdeteksi berbahaya',
            self::UNVERIFIED => 'Belum diperiksa',
            self::SUSPICIOUS => 'Mencurigakan',
        };
    }
}
