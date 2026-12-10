<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GraduationRecord extends Model
{
    protected $fillable = [
        'batch_name',
        'nis',
        'name',
        'status',
        'attributes_json',
    ];

    protected function casts(): array
    {
        return [
            'attributes_json' => 'array',
        ];
    }

    public static function normalizeNis(string $nis): string
    {
        return mb_strtolower(preg_replace('/[\s.\-\/]+/u', '', trim($nis)) ?? '');
    }

    public static function normalizeName(string $name): string
    {
        // Hapus apostrof (mis. A'isyah, Ma'ruf, Rifa'i -> Aisyah, Maruf, Rifai), ubah tanda baca lain jadi spasi.
        $clean = preg_replace('/[\'`’]+/u', '', trim($name)) ?? '';
        $clean = preg_replace('/[.,\-]+/u', ' ', $clean) ?? '';
        $clean = preg_replace('/\s+/u', ' ', trim($clean)) ?? '';

        return mb_strtolower($clean);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];
        $letters = [];
        foreach ($parts as $p) {
            if ($p !== '') {
                $letters[] = mb_strtoupper(mb_substr($p, 0, 1));
            }
            if (count($letters) === 2) {
                break;
            }
        }

        return implode('', $letters) ?: 'S';
    }
}
