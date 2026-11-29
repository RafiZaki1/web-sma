<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Nomor tiket acak (tidak berurutan) agar status aduan tidak bisa ditebak orang lain. */
class Ticket
{
    public static function make(string $prefix, string $model): string
    {
        do {
            // Hindari karakter yang mudah tertukar saat dibacakan (0/O, 1/I/L).
            $code = strtr(Str::upper(Str::random(6)), ['0' => 'X', 'O' => 'Y', '1' => 'Z', 'I' => 'W', 'L' => 'Q']);
            $ticket = $prefix.'-'.now()->format('ym').'-'.$code;
        } while ($model::where('ticket', $ticket)->exists());

        return $ticket;
    }
}
