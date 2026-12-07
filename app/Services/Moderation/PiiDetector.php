<?php

namespace App\Services\Moderation;

class PiiDetector
{
    /** @return 'nik'|'phone'|null Jenis data pribadi yang ditemukan (nilainya tidak dikembalikan). */
    public function detect(string $text): ?string
    {
        // Tautan WhatsApp memuat nomor HP; tautan lain dibuang agar ID panjang di URL tidak dianggap NIK.
        if (preg_match('~(?:wa\.me/|api\.whatsapp\.com/send\?phone=)\+?\d{9,}~i', $text)) {
            return 'phone';
        }
        $text = preg_replace('~https?://\S+~i', ' ', $text) ?? $text;

        if (preg_match('/(?<!\d)(?:\d[ .\-]?){15}\d(?![ .\-]?\d)/', $text)) {
            return 'nik';
        }

        // Nomor seluler Indonesia: 08xx, 628xx, atau +628xx, boleh dipisah spasi/titik/strip.
        if (preg_match('/(?<!\d)(?:\+?62|0)[ .\-()]*8(?:[ .\-()]*\d){7,11}(?!\d)/', $text)) {
            return 'phone';
        }

        return null;
    }
}
