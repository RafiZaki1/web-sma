<?php

namespace App\Models;

use App\Support\Ticket;
use Illuminate\Database\Eloquent\Model;

class InformationRequest extends Model
{
    public const STATUSES = ['Baru', 'Diverifikasi', 'Diproses', 'Selesai', 'Ditolak'];

    protected $fillable = ['ticket', 'name', 'nik', 'email', 'whatsapp', 'details', 'purpose', 'status', 'admin_note'];

    protected static function booted(): void
    {
        static::creating(fn (self $m) => $m->ticket ??= Ticket::make('PPID', static::class));
    }
}
