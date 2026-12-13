<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBoxMessage extends Model
{
    public const TYPES = [
        'pertanyaan' => 'Ajukan Pertanyaan',
        'masukan' => 'Beri Masukan & Saran',
    ];

    public const STATUSES = ['Baru', 'Diproses', 'Selesai'];

    public const CATEGORIES = [
        'Pendaftaran SPMB',
        'Kurikulum & Akademik',
        'Kesiswaan & Ekskul',
        'Fasilitas & Sarpras',
        'Layanan Alumni & TU',
        'Informasi Umum',
    ];

    protected $fillable = [
        'ticket',
        'type',
        'name',
        'whatsapp',
        'email',
        'category',
        'message',
        'status',
        'admin_note',
    ];

    public static function nextTicket(string $type = 'pertanyaan'): string
    {
        $prefix = $type === 'masukan' ? 'SRN' : 'TNY';
        $year = now()->format('Y');
        $seq = static::whereYear('created_at', $year)->count() + 1;

        do {
            $ticket = sprintf('%s-%s-%04d', $prefix, $year, $seq++);
        } while (static::where('ticket', $ticket)->exists());

        return $ticket;
    }
}
