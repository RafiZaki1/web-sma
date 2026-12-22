<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Teaching & educational support staff directory for SMAN 1 Kota Mojokerto.
 * Safe to re-run: matches by normalized plain name or NIP and never duplicates existing records.
 */
class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            ['name' => 'Subandi, S.Pd., M.Pd.', 'role' => 'Kepala Sekolah', 'photo_url' => '/images/kepala-sekolah.webp'],
            ['name' => 'Dra. Dyah Renaningtyas', 'role' => 'Guru Sejarah', 'photo_url' => '/images/guru/mg-7386-683x1024.webp'],
            ['name' => 'Titik Muslikah, S.Pd.I.', 'role' => 'Guru PAI', 'photo_url' => '/images/guru/mg-7178-683x1024.webp'],
            ['name' => 'Drs. Suwarno', 'role' => 'Guru Sejarah', 'photo_url' => '/images/guru/salinan-mg-7775-683x1024.webp'],
            ['name' => 'Pujianto, S.Pd.', 'role' => 'Guru Geografi', 'photo_url' => '/images/guru/salinan-mg-7770-683x1024.webp'],
            ['name' => 'Dhesy Purwandhany, S.Pd.I.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7235-683x1024.webp'],
            ['name' => 'Agus Budi Setiawan, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7253-683x1024.webp'],
            ['name' => 'Heny Tri Mayasari, M.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => '/images/guru/mg-7328-683x1024.webp'],
            ['name' => 'Hilda Purnamasari, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/hilda.webp'],
            ['name' => "Issya'idah, S.Pd.", 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7321-683x1024.webp'],
            ['name' => 'Tutik Rochana, S.Pd.', 'role' => 'Guru Bahasa Indonesia', 'photo_url' => '/images/guru/mg-7184-683x1024.webp'],
            ['name' => 'Adri Nirmala, S.Pd.', 'role' => 'Guru Bahasa Indonesia dan Bahasa Jawa', 'photo_url' => '/images/guru/mg-7201-683x1024.webp'],
            ['name' => 'Aida Wulaningsih, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7271-683x1024.webp'],
            ['name' => 'Cahyanti Lusiandri, S.Pd.', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7209-683x1024.webp'],
            ['name' => 'Drs. Teguh Widodo', 'role' => 'Guru Bahasa Inggris', 'photo_url' => '/images/guru/mg-7221-683x1024.webp'],
            ['name' => 'Arif Suryanto, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => '/images/guru/mg-7219-683x1024.webp'],
            ['name' => 'Rifdah Awaliyah Zuhroh, S.Pd.', 'role' => 'Guru Bahasa Jawa', 'photo_url' => '/images/guru/mg-7267-683x1024.webp'],
            ['name' => 'Yuli Amalia, S.Pd.', 'role' => 'Guru Bahasa Jepang', 'photo_url' => '/images/guru/mg-7280-683x1024.webp'],
            ['name' => 'Dra. Sukmi Aminatun', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7194-683x1024.webp'],
            ['name' => 'Lailatul Maqfiroh, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7190-683x1024.webp'],
            ['name' => 'Setiawan Aji Saputra, S.Pd.', 'role' => 'Guru Biologi dan PKWU', 'photo_url' => '/images/guru/mg-7275-683x1024.webp'],
            ['name' => 'Sri Suyanti, S.Pd.', 'role' => 'Guru Biologi', 'photo_url' => '/images/guru/mg-7197-683x1024.webp'],
            ['name' => "Alfiyah Mu'arofah, S.Pd.", 'role' => 'Guru BK', 'photo_url' => '/images/guru/mg-7203-683x1024.webp'],
            ['name' => 'M. Dwi Maulidan', 'role' => 'Guru BK dan PKWU', 'photo_url' => '/images/guru/mg-7215-683x1024.webp'],
        ];

        foreach ($teachers as $i => $t) {
            $teacher = Teacher::firstOrCreate(['name' => $t['name']], $t + ['sort_order' => ($i + 1) * 10]);
            if ($teacher->photo_url && (str_starts_with($teacher->photo_url, 'http') || $teacher->photo_url === '/images/kepala-sekolah.jpg')) {
                $teacher->update(['photo_url' => $t['photo_url']]);
            }
        }

        self::syncOfficialDirectory();
    }

    /**
     * Sinkronisasi daftar resmi guru & tendik dari Dapodik tanpa menggandakan data yang sudah ada.
     * Menambahkan NIP pada data eksisting bila kosong, serta menambah guru/tendik baru tanpa foto (foto menyusul).
     */
    public static function syncOfficialDirectory(): void
    {
        $existing = Teacher::all();
        $byNip = [];
        $byKey = [];

        foreach ($existing as $row) {
            if ($row->nip) {
                $byNip[$row->nip] = $row;
            }
            $byKey[self::normalizeNameKey($row->name)] = $row;
        }

        $guruOrder = 250;
        $tendikOrder = 700;

        foreach (self::OFFICIAL_DIRECTORY as [$rawName, $nip, $ptk]) {
            $name = self::formatDisplayName($rawName);
            $key = self::normalizeNameKey($name);

            $match = ($nip && isset($byNip[$nip])) ? $byNip[$nip] : ($byKey[$key] ?? null);
            if ($match) {
                if ($nip && ! $match->nip) {
                    $match->update(['nip' => $nip]);
                }
                continue;
            }

            $isTendik = $ptk === 'Tenaga Kependidikan';
            $role = match ($ptk) {
                'Kepala Sekolah' => 'Kepala Sekolah',
                'Tenaga Kependidikan' => 'Tenaga Kependidikan',
                default => 'Guru Mata Pelajaran',
            };

            $created = Teacher::create([
                'name' => $name,
                'role' => $role,
                'nip' => $nip,
                'photo_url' => null,
                'staff_type' => $isTendik ? 'tendik' : 'pendidik',
                'is_active' => true,
                'is_sample' => false,
                'sort_order' => $isTendik ? $tendikOrder : $guruOrder,
            ]);

            if ($isTendik) {
                $tendikOrder += 10;
            } else {
                $guruOrder += 10;
            }

            if ($nip) {
                $byNip[$nip] = $created;
            }
            $byKey[$key] = $created;
        }
    }

    private static function formatDisplayName(string $raw): string
    {
        $name = preg_replace('/,\s*SPD$/i', ', S.Pd.', trim($raw));
        if ($name !== Str::upper($name)) {
            return $name;
        }

        $lower = Str::lower($name);
        $words = preg_split('/\s+/', $lower);
        $formatted = array_map(function ($w) {
            if (preg_match('/^[a-z]\.$/', $w)) {
                return Str::upper($w);
            }
            if ($w === 's.pd.') {
                return 'S.Pd.';
            }

            return Str::upper(mb_substr($w, 0, 1)).mb_substr($w, 1);
        }, $words);

        return implode(' ', $formatted);
    }

    private static function normalizeNameKey(string $name): string
    {
        $plain = Str::before($name, ',');
        $plain = preg_replace('/^((Dra?s?|Dr|Ir|Hj?|Prof)\.\s*)+/i', '', trim($plain));
        $key = Str::lower($plain);
        $key = str_replace(['setyawan', 'lusiandari', 'amaliya', 'henny'], ['setiawan', 'lusiandri', 'amalia', 'heny'], $key);

        return preg_replace('/[^a-z0-9]/', '', $key);
    }

    /** [nama, nip|null, jenis_ptk] — data resmi Dapodik SMAN 1 Kota Mojokerto (22 Des 2026). */
    private const OFFICIAL_DIRECTORY = [
        // Tenaga Pendidik (51 orang)
        ['Abraham Manase Danga', '198703132020121011', 'Guru'],
        ['Adri Nirmala', '198505212011012008', 'Guru'],
        ['Agus Budi Setyawan', '198408202024211001', 'Guru'],
        ['Ahmed Faizal Rizfanny', '198910222022211015', 'Guru'],
        ['Akhmad Firman Syahdian', '198006012024211001', 'Guru'],
        ['Arief Firmansyah', '199206302024211005', 'Guru'],
        ['Arif Suryanto', '198009202015031002', 'Guru'],
        ['Aris Kuswantoro', '198809232022211010', 'Guru'],
        ['Bakti Yuliandri', '199207222022211016', 'Guru'],
        ['Cahyanti Lusiandari', '197209092006042022', 'Guru'],
        ['Cipta Sari Vilasih', '198104222009032003', 'Guru'],
        ['Dewi Amiyanti', '196812151993012003', 'Guru'],
        ['Dhesy Purwandhany', '198512212009032006', 'Guru'],
        ['DINDA SYAFITRI', '199602282022212011', 'Guru'],
        ['Eka Novia Setyorini', '199011062015042002', 'Guru'],
        ['Ending Susiawan', '198610232022211013', 'Guru'],
        ['HANIATUR ROFIQOH UMAR', '199404262022212020', 'Guru'],
        ['HENNY TRI MAYA SARI', '199110262025212088', 'Guru'],
        ['Hilda Purnamasari', '199107162022212023', 'Guru'],
        ["ISSYA'IDAH", '198611192025212068', 'Guru'],
        ['Kutmawati', '196812052005012007', 'Guru'],
        ['Lailatul Maqfiroh', '199101212023212027', 'Guru'],
        ['Lilis Setiyoningsih', '199304042022212021', 'Guru'],
        ['LINDA SEPTANTI PUTRI', '199709052025212092', 'Guru'],
        ['Maimanah S Karunia', '198304262024212012', 'Guru'],
        ['Misti,SPD', '196803132003122002', 'Guru'],
        ['MUHAMMAD GUNAWAN SADJALI', '199904302025211064', 'Guru'],
        ['NISWATUL AINIYAH', '199211182025212085', 'Guru'],
        ['NITA BINTININGTIYAS', '199408282025212148', 'Guru'],
        ['NUR AINI LAILIYA HANUM', '199709142025212104', 'Guru'],
        ['OKY DUA OKTANINGTYAS', '199610222025212113', 'Guru'],
        ['Pristiyo Joko Utomo', '196710051991021002', 'Guru'],
        ['Pujianto', '196702111998021002', 'Guru'],
        ['RIFDAH AWALIYAH ZUHROH', '199908222025212063', 'Guru'],
        ['Rochmat', '197710022006041013', 'Guru'],
        ['SETIAWAN AJI SAPUTRA', '199703242024211019', 'Guru'],
        ["SIFULAN USATIDATUL MA'ADALLOH", '199708172023212022', 'Guru'],
        ['Siti Maslukhah', '198209292015032001', 'Guru'],
        ['Slamet Mahmudi', '197007212005011010', 'Guru'],
        ["Su'eli", '198712052024212005', 'Guru'],
        ['Sukmi Aminatun', '196807302005012006', 'Guru'],
        ['Sumijati', '196810142007012015', 'Guru'],
        ['Syamsul Huda', '199101222024211003', 'Guru'],
        ['Titik Muslikah', '198004152006042029', 'Guru'],
        ['Tutik Rochana', '197102272024212004', 'Guru'],
        ['TUTIUL FAIZAH', '199610072023212021', 'Guru'],
        ['Umi Takhammulil Fadlilah', '198906072025212033', 'Guru'],
        ['Wicak Suryatmojo', '198612082011011004', 'Guru'],
        ['Yani Ardinata', '198509062024212007', 'Guru'],
        ['Yeni Anggraeni', '198806152024212016', 'Guru'],
        ['Yuli Amaliya', '199407212025212135', 'Guru'],

        // Tenaga Kependidikan & Kepala Sekolah (26 orang)
        ['ACHLUL LATIF FIRDAUS', '199110052025211154', 'Tenaga Kependidikan'],
        ['Adhista Wildhan Achmad Fauzan', '199705212025211084', 'Tenaga Kependidikan'],
        ['ANGGIE DEMITRA', '199205282025212129', 'Tenaga Kependidikan'],
        ['ANNA ANGGRAINI', '199403112025212133', 'Tenaga Kependidikan'],
        ['BAGUT DIAN KRISWANTO', null, 'Tenaga Kependidikan'],
        ['CANDRA HARIADI', '198905282025211098', 'Tenaga Kependidikan'],
        ['CHUMAIROH', '199611102025212149', 'Tenaga Kependidikan'],
        ['ELIS NOVITA SARI', '199011292025212083', 'Tenaga Kependidikan'],
        ['ELOK FATWA PRAMESWARI', '199412152025212116', 'Tenaga Kependidikan'],
        ['Endang Wijayati', '196903142025212001', 'Tenaga Kependidikan'],
        ['HADI SUCIPTO', '197006202025211028', 'Tenaga Kependidikan'],
        ['Harry Agung Trinugroho', '198004282025211070', 'Tenaga Kependidikan'],
        ['Jupriyanto', '197703042014081002', 'Tenaga Kependidikan'],
        ['M. HABIB UBAIDILLAH', '198907052025211161', 'Tenaga Kependidikan'],
        ['MAHILDA HAYU PAMUJI ASIH', null, 'Tenaga Kependidikan'],
        ['MASKUR ROMDHONI', '198305032025211113', 'Tenaga Kependidikan'],
        ['MOHAMAD YUSUF DWI WAHYU KURNIAWAN', '199507102025211115', 'Tenaga Kependidikan'],
        ['Nia Putri Rezkyanti', '199502042025212114', 'Tenaga Kependidikan'],
        ['RIA SEFIONI DIANTI', '199509162025212091', 'Tenaga Kependidikan'],
        ['Riyanto', '198409262025211079', 'Tenaga Kependidikan'],
        ['SAMDI', '198207132025211102', 'Tenaga Kependidikan'],
        ['SOESILO', null, 'Tenaga Kependidikan'],
        ['Subandi', '197207061998021003', 'Kepala Sekolah'],
        ['SUTONO', '197609112025211059', 'Tenaga Kependidikan'],
        ['USMAN', null, 'Tenaga Kependidikan'],
        ['YUSMA AHADIAN AL HAMDI', '200205132025211014', 'Tenaga Kependidikan'],
    ];
}
