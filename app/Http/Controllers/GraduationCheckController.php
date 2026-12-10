<?php

namespace App\Http\Controllers;

use App\Models\GraduationRecord;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class GraduationCheckController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        if (Setting::get('show_kelulusan') !== '1' || ! Schema::hasTable('graduation_records')) {
            return response()->json([
                'message' => 'Layanan cek kelulusan saat ini belum dibuka.',
            ], 403);
        }

        $openAtRaw = (string) (Setting::get('kelulusan_open_at') ?? '');
        if ($openAtRaw !== '') {
            try {
                $openAt = Carbon::parse($openAtRaw, 'Asia/Jakarta');
                if (Carbon::now('Asia/Jakarta')->lt($openAt)) {
                    $label = $openAt->locale('id')->translatedFormat('d F Y \p\u\k\u\l H:i').' WIB';

                    return response()->json([
                        'message' => "Pengumuman kelulusan baru dibuka pada {$label}.",
                    ], 403);
                }
            } catch (\Throwable) {
                // Abaikan format tanggal tidak valid.
            }
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'nis' => ['required', 'string', 'min:3', 'max:60'],
        ], [
            'name.required' => 'Masukkan nama lengkap siswa.',
            'name.min' => 'Masukkan minimal 3 huruf dari nama lengkap siswa.',
            'nis.required' => 'Masukkan NIS siswa.',
            'nis.min' => 'NIS terlalu pendek.',
        ]);

        $rawNis = trim($validated['nis']);
        $inputNis = GraduationRecord::normalizeNis($rawNis);
        $inputName = GraduationRecord::normalizeName($validated['name']);
        $nameTokens = array_values(array_filter(explode(' ', $inputName)));

        // Query aman untuk SQLite, MySQL, dan PostgreSQL (pakai tanda kutip tunggal untuk string literal).
        $candidates = GraduationRecord::query()
            ->where(function ($q) use ($rawNis, $inputNis) {
                $q->where('nis', $rawNis)
                    ->orWhereRaw("LOWER(REPLACE(REPLACE(REPLACE(REPLACE(nis, ' ', ''), '-', ''), '.', ''), '/', '')) = ?", [$inputNis]);
            })
            ->get();

        // Fallback: bila file punya kolom NIS & NISN sekaligus dan siswa memasukkan NISN-nya.
        if ($candidates->isEmpty()) {
            $driver = GraduationRecord::query()->getConnection()->getDriverName();
            $castType = in_array($driver, ['mysql', 'mariadb'], true) ? 'CHAR' : 'TEXT';

            $candidates = GraduationRecord::query()
                ->whereRaw("LOWER(CAST(attributes_json AS {$castType})) LIKE ?", ['%'.$inputNis.'%'])
                ->get()
                ->filter(function (GraduationRecord $rec) use ($inputNis) {
                    foreach (($rec->attributes_json ?? []) as $label => $val) {
                        $normLabel = mb_strtolower(trim((string) $label));
                        if (preg_match('/^(nis|nisn|no\.?\s*induk|nomor\s*induk|no\.?\s*peserta)/i', $normLabel)) {
                            if (GraduationRecord::normalizeNis((string) $val) === $inputNis) {
                                return true;
                            }
                        }
                    }

                    return false;
                })
                ->values();
        }

        $matched = $candidates->first(function (GraduationRecord $record) use ($inputName, $nameTokens) {
            $recordName = GraduationRecord::normalizeName($record->name);
            if ($recordName === $inputName) {
                return true;
            }
            if ($nameTokens === []) {
                return false;
            }
            $recordWords = array_values(array_filter(explode(' ', $recordName)));
            // Setiap kata yang diketik siswa harus cocok dengan awal/keseluruhan kata pada nama asli
            // (mencegah tebakan acak 2 huruf seperti "an", tetap ramah jika nama tengah tidak diketik).
            foreach ($nameTokens as $token) {
                $foundWord = false;
                foreach ($recordWords as $word) {
                    if ($word === $token || (mb_strlen($token) >= 3 && str_starts_with($word, $token))) {
                        $foundWord = true;
                        break;
                    }
                }
                if (! $foundWord) {
                    return false;
                }
            }

            return true;
        });

        if (! $matched) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan. Pastikan penulisan Nama dan NIS sesuai dengan data sekolah.',
            ], 404);
        }

        $fields = [];
        foreach (($matched->attributes_json ?? []) as $label => $value) {
            $val = trim((string) $value);
            if ($val === '') {
                continue;
            }
            $fields[] = [
                'label' => (string) $label,
                'value' => $val,
            ];
        }

        $upperStatus = mb_strtoupper(trim($matched->status));
        $tone = 'info';
        if (str_contains($upperStatus, 'TIDAK') || str_contains($upperStatus, 'BELUM') || str_contains($upperStatus, 'GAGAL')) {
            $tone = 'tidak_lulus';
        } elseif (str_contains($upperStatus, 'LULUS')) {
            $tone = 'lulus';
        }

        return response()->json([
            'data' => [
                'name' => $matched->name,
                'nis' => $matched->nis,
                'status' => $matched->status,
                'status_tone' => $tone,
                'initials' => $matched->initials(),
                'year' => Setting::get('kelulusan_year') ?: '2025/2026',
                'fields' => $fields,
            ],
        ]);
    }
}
