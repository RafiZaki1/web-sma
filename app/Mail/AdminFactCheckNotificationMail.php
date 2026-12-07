<?php

namespace App\Mail;

use App\Models\FactCheck;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminFactCheckNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public FactCheck $factCheck) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Laporan cek fakta baru menunggu verifikasi');
    }

    public function content(): Content
    {
        // View HTML biasa, bukan markdown: markdown akan mengubah teks pelapor menjadi tautan.
        return new Content(view: 'emails.fact-check-report', with: [
            'link' => self::defang((string) $this->factCheck->source_url),
            'note' => self::defang((string) $this->factCheck->reporter_note),
            'category' => FactCheck::CATEGORIES[$this->factCheck->kategori] ?? 'Lainnya',
            'adminUrl' => route('admin.factcheck', ['laporan' => $this->factCheck->id]),
        ]);
    }

    /** "https://situs.com" -> "hxxps://situs[.]com" agar aplikasi email tidak membuatnya bisa diklik. */
    public static function defang(string $text): string
    {
        return preg_replace_callback('~(?:https?://|www\.)\S+~i', function (array $m) {
            return str_replace('.', '[.]', preg_replace('~^http~i', 'hxxp', $m[0]));
        }, $text) ?? '';
    }
}
