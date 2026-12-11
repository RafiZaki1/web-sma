<?php

use App\Support\Sekolah;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (! Schema::hasTable('facilities')) {
            Schema::create('facilities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('quantity', 80)->nullable();
                $table->text('description')->nullable();
                $table->string('photo_url', 500)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $sarpras = config('sekolah.sarpras', []);
            if ($sarpras !== []) {
                $rows = [];
                foreach ($sarpras as $f) {
                    $qty = Sekolah::filled($f['jumlah'] ?? '') ? trim((string) $f['jumlah']) : null;
                    $photo = Sekolah::filled($f['foto'] ?? '') ? trim((string) $f['foto']) : null;
                    $rows[] = [
                        'name' => (string) ($f['nama'] ?? ''),
                        'quantity' => $qty,
                        'description' => (string) ($f['deskripsi'] ?? ''),
                        'photo_url' => $photo,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                DB::table('facilities')->insert($rows);
            }
        }

        if (! Schema::hasTable('org_members')) {
            Schema::create('org_members', function (Blueprint $table) {
                $table->id();
                $table->string('group_key', 30)->index();
                $table->string('position');
                $table->string('name')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $struktur = config('sekolah.struktur', []);
            $rows = [];
            if (! empty($struktur['pimpinan'])) {
                $p = $struktur['pimpinan'];
                $rows[] = [
                    'group_key' => 'pimpinan',
                    'position' => (string) ($p['jabatan'] ?? 'Kepala Sekolah'),
                    'name' => Sekolah::filled($p['nama'] ?? '') ? trim((string) $p['nama']) : null,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (['mitra', 'wakil', 'koordinator'] as $group) {
                foreach ($struktur[$group] ?? [] as $p) {
                    $rows[] = [
                        'group_key' => $group,
                        'position' => (string) ($p['jabatan'] ?? ''),
                        'name' => Sekolah::filled($p['nama'] ?? '') ? trim((string) $p['nama']) : null,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
            if ($rows !== []) {
                DB::table('org_members')->insert($rows);
            }
        }

        if (! Schema::hasTable('history_milestones')) {
            Schema::create('history_milestones', function (Blueprint $table) {
                $table->id();
                $table->string('year_label', 60);
                $table->string('title');
                $table->text('description');
                $table->string('source_url', 500)->nullable();
                $table->timestamps();
            });

            $sejarah = config('sekolah.sejarah', []);
            if ($sejarah !== []) {
                $rows = [];
                foreach ($sejarah as $t) {
                    $rows[] = [
                        'year_label' => (string) ($t['tahun'] ?? ''),
                        'title' => (string) ($t['judul'] ?? ''),
                        'description' => (string) ($t['isi'] ?? ''),
                        'source_url' => ! empty($t['sumber']) ? (string) $t['sumber'] : null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                DB::table('history_milestones')->insert($rows);
            }
        }

        if (! Schema::hasTable('alumni_services')) {
            Schema::create('alumni_services', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->json('requirements');
                $table->json('steps');
                $table->boolean('is_sample')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $alumni = config('sekolah.alumni', []);
            $isSample = (bool) ($alumni['layanan_contoh'] ?? false);
            $rows = [];
            foreach ($alumni['layanan'] ?? [] as $svc) {
                $rows[] = [
                    'title' => (string) ($svc['judul'] ?? ''),
                    'requirements' => json_encode(array_values($svc['persyaratan'] ?? []), JSON_UNESCAPED_UNICODE),
                    'steps' => json_encode(array_values($svc['alur'] ?? []), JSON_UNESCAPED_UNICODE),
                    'is_sample' => $isSample,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            if ($rows !== []) {
                DB::table('alumni_services')->insert($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_services');
        Schema::dropIfExists('history_milestones');
        Schema::dropIfExists('org_members');
        Schema::dropIfExists('facilities');
    }
};
