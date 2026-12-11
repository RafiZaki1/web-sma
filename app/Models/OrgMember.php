<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class OrgMember extends Model
{
    public const GROUPS = [
        'pimpinan' => 'Pimpinan (Kepala Sekolah)',
        'mitra' => 'Unsur Pendukung (Komite & Kepala TU)',
        'wakil' => 'Wakil Kepala Sekolah',
        'koordinator' => 'Koordinator & Unit',
    ];

    protected $fillable = [
        'group_key',
        'position',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getGroupLabelAttribute(): string
    {
        return self::GROUPS[$this->group_key] ?? $this->group_key;
    }

    /**
     * Kembalikan struktur dikelompokkan ['pimpinan', 'mitra', 'wakil', 'koordinator'],
     * atau null jika tabel belum tersedia / kosong.
     */
    public static function groupedForChart(): ?array
    {
        try {
            if (! Schema::hasTable('org_members')) {
                return null;
            }

            $rows = static::query()->where('is_active', true)->orderBy('id')->get();
            if ($rows->isEmpty()) {
                return null;
            }

            $toItem = fn (self $m) => ['jabatan' => $m->position, 'nama' => (string) ($m->name ?? '')];
            $pimpinan = $rows->firstWhere('group_key', 'pimpinan');

            return [
                'pimpinan' => $pimpinan ? $toItem($pimpinan) : ['jabatan' => 'Kepala Sekolah', 'nama' => ''],
                'mitra' => $rows->where('group_key', 'mitra')->map($toItem)->values()->all(),
                'wakil' => $rows->where('group_key', 'wakil')->map($toItem)->values()->all(),
                'koordinator' => $rows->where('group_key', 'koordinator')->map($toItem)->values()->all(),
            ];
        } catch (\Throwable) {
            return null;
        }
    }
}
