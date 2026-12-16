<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GraduationRecord;
use App\Models\Setting;
use App\Support\GraduationFileParser;
use App\Support\Search;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use InvalidArgumentException;

class GraduationController extends Controller
{
    public function index(Request $request): View
    {
        $tableReady = Schema::hasTable('graduation_records');
        $records = null;
        $totalCount = 0;
        $passedCount = 0;
        $otherCount = 0;
        $columns = [];
        $statusOptions = [];
        $classOptions = [];

        $q = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $classFilter = trim((string) $request->query('kelas', ''));

        if ($tableReady) {
            $allRecords = GraduationRecord::query()->get(['status', 'attributes_json']);
            $totalCount = $allRecords->count();

            $classSet = [];
            $statusSet = [];
            foreach ($allRecords as $item) {
                $st = trim((string) $item->status);
                if ($st !== '') {
                    $statusSet[$st] = $st;
                }
                $upper = mb_strtoupper($st);
                if (str_contains($upper, 'TIDAK') || str_contains($upper, 'BELUM') || str_contains($upper, 'GAGAL')) {
                    $otherCount++;
                } elseif (str_contains($upper, 'LULUS')) {
                    $passedCount++;
                } else {
                    $otherCount++;
                }

                if (is_array($item->attributes_json)) {
                    if ($columns === []) {
                        $columns = array_keys($item->attributes_json);
                    }
                    foreach ($item->attributes_json as $k => $v) {
                        if (mb_strtolower(trim((string) $k)) === 'kelas' && trim((string) $v) !== '') {
                            $cls = trim((string) $v);
                            $classSet[$cls] = $cls;
                        }
                    }
                }
            }
            asort($statusSet);
            asort($classSet);
            $statusOptions = array_values($statusSet);
            $classOptions = array_values($classSet);

            $query = GraduationRecord::query()->orderBy('name')->orderBy('nis');
            if ($q !== '') {
                Search::any($query, ['name', 'nis', 'status'], $q);
            }
            if ($statusFilter !== '') {
                $query->whereRaw('LOWER(status) = ?', [mb_strtolower($statusFilter)]);
            }
            if ($classFilter !== '') {
                $driver = GraduationRecord::query()->getConnection()->getDriverName();
                $castType = in_array($driver, ['mysql', 'mariadb'], true) ? 'CHAR' : 'TEXT';
                $query->whereRaw("LOWER(CAST(attributes_json AS {$castType})) LIKE ?", ['%"'.mb_strtolower($classFilter).'"%']);
            }

            $records = $query->paginate(25)->withQueryString();
        }

        $openAtRaw = (string) (Setting::get('kelulusan_open_at') ?? '');
        $openAt = null;
        if ($openAtRaw !== '') {
            try {
                $openAt = Carbon::parse($openAtRaw, 'Asia/Jakarta');
            } catch (\Throwable) {
                $openAt = null;
            }
        }
        $enabled = Setting::get('show_kelulusan') === '1';
        $showPrint = Setting::get('kelulusan_show_print') !== '0';
        $isScheduled = $enabled && $openAt !== null && Carbon::now('Asia/Jakarta')->lt($openAt);

        return view('admin.kelulusan', [
            'tableReady' => $tableReady,
            'enabled' => $enabled,
            'showPrint' => $showPrint,
            'isScheduled' => $isScheduled,
            'openAtInput' => $openAt ? $openAt->format('Y-m-d\TH:i') : '',
            'openAtLabel' => $openAt ? $openAt->locale('id')->translatedFormat('d F Y, H:i').' WIB' : '',
            'externalUrl' => (string) (Setting::get('kelulusan_external_url') ?? ''),
            'title' => Setting::get('kelulusan_title') ?: 'Cek Kelulusan Siswa',
            'year' => Setting::get('kelulusan_year') ?: '2025/2026',
            'note' => Setting::get('kelulusan_note') ?: 'Masukkan nama lengkap dan NIS Anda untuk melihat status kelulusan resmi dari sekolah.',
            'records' => $records,
            'totalCount' => $totalCount,
            'passedCount' => $passedCount,
            'otherCount' => $otherCount,
            'columns' => $columns,
            'statusOptions' => $statusOptions,
            'classOptions' => $classOptions,
            'q' => $q,
            'statusFilter' => $statusFilter,
            'classFilter' => $classFilter,
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'show_kelulusan' => ['nullable', 'boolean'],
            'kelulusan_show_print' => ['nullable', 'boolean'],
            'kelulusan_title' => ['required', 'string', 'max:120'],
            'kelulusan_year' => ['required', 'string', 'max:40'],
            'kelulusan_open_at' => ['nullable', 'date'],
            'kelulusan_external_url' => ['nullable', 'url', 'max:500'],
            'kelulusan_note' => ['nullable', 'string', 'max:500'],
        ]);

        $openAtStored = '';
        if (! empty($data['kelulusan_open_at'])) {
            $openAtStored = Carbon::parse($data['kelulusan_open_at'], 'Asia/Jakarta')->format('Y-m-d H:i:s');
        }

        Setting::saveMany([
            'show_kelulusan' => $request->boolean('show_kelulusan') ? '1' : '0',
            'kelulusan_show_print' => $request->boolean('kelulusan_show_print') ? '1' : '0',
            'kelulusan_title' => trim($data['kelulusan_title']),
            'kelulusan_year' => trim($data['kelulusan_year']),
            'kelulusan_open_at' => $openAtStored,
            'kelulusan_external_url' => trim((string) ($data['kelulusan_external_url'] ?? '')),
            'kelulusan_note' => trim((string) ($data['kelulusan_note'] ?? '')),
        ]);

        $state = $request->boolean('show_kelulusan') ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Pengaturan Cek Kelulusan disimpan (fitur {$state} di halaman Pengumuman).");
    }

    public function import(Request $request, GraduationFileParser $parser): RedirectResponse
    {
        if (! Schema::hasTable('graduation_records')) {
            return back()->with('error', 'Tabel data kelulusan belum tersedia. Klik tombol "Perbarui database" di atas terlebih dahulu.');
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,tsv,txt,pdf', 'max:10240'],
            'replace' => ['nullable', 'boolean'],
        ], [
            'file.required' => 'Pilih file data kelulusan terlebih dahulu.',
            'file.mimes' => 'Format file harus Excel (.xlsx, .xls), CSV, TXT, atau PDF.',
        ]);

        $uploaded = $request->file('file');
        $ext = strtolower($uploaded->getClientOriginalExtension() ?: $uploaded->extension() ?: '');
        $batchName = $uploaded->getClientOriginalName();

        try {
            $parsed = $parser->parse($uploaded->getRealPath(), $ext);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $replace = $request->boolean('replace', true);
        $now = now();

        DB::transaction(function () use ($parsed, $replace, $batchName, $now) {
            if ($replace) {
                GraduationRecord::query()->delete();
            }

            $rows = array_map(fn (array $item) => [
                'batch_name' => $batchName,
                'nis' => $item['nis'],
                'name' => $item['name'],
                'status' => $item['status'],
                'attributes_json' => json_encode($item['attributes'], JSON_UNESCAPED_UNICODE),
                'created_at' => $now,
                'updated_at' => $now,
            ], $parsed);

            foreach (array_chunk($rows, 200) as $chunk) {
                GraduationRecord::insert($chunk);
            }
        });

        $count = count($parsed);

        return back()->with('status', "Berhasil mengimpor {$count} data siswa dari berkas {$batchName}.");
    }

    public function template(): Response
    {
        $csv = implode("\r\n", [
            'NIS,Nama,Kelas,Alamat,Status',
            '2026001,Alya Rahmawati,XII-1,"Jl. Mojopahit No. 12, Mojokerto",LULUS',
            '2026002,Bima Pratama Putra,XII-2,"Jl. Gajah Mada No. 45, Mojokerto",LULUS',
            '2026003,Citra Dewi Lestari,XII-3,"Jl. Pahlawan No. 8, Mojokerto",TIDAK LULUS',
        ])."\r\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-kelulusan-sman1.csv"',
        ]);
    }

    public function destroy(GraduationRecord $record): RedirectResponse
    {
        $record->delete();

        return back()->with('status', 'Data siswa dihapus.');
    }

    public function clear(): RedirectResponse
    {
        if (Schema::hasTable('graduation_records')) {
            GraduationRecord::query()->delete();
        }

        return back()->with('status', 'Semua data kelulusan berhasil dikosongkan.');
    }
}
