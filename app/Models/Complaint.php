<?php

namespace App\Models;

use App\Support\Ticket;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    public const CATEGORIES = [
        'layanan' => 'Layanan sekolah',
        'sarpras' => 'Sarana prasarana',
        'akademik' => 'Akademik',
        'perundungan' => 'Perundungan (bullying)',
        'lainnya' => 'Lainnya',
    ];

    public const STATUSES = ['Diterima', 'Ditelaah', 'Ditindaklanjuti', 'Selesai'];

    protected $fillable = ['ticket', 'category', 'body', 'attachment_path', 'is_anonymous', 'name', 'contact', 'status', 'admin_note'];

    protected $casts = ['is_anonymous' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(fn (self $m) => $m->ticket ??= Ticket::make('ADU', static::class));
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }
}
