<?php

namespace App\Admin;

use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\AlumniService;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\Document;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\HistoryMilestone;
use App\Models\InformationRequest;
use App\Models\MenuItem;
use App\Models\OrgMember;
use App\Models\QuestionBoxMessage;
use App\Models\SpmbInquiry;
use App\Models\SpmbTrack;
use App\Models\Teacher;
use App\Models\TracerResponse;
use Illuminate\Validation\Rule;

/**
 * Field definitions that drive the generic admin CRUD screens.
 * Field types: text, textarea, number, date, select, image, lines, readonly.
 */
class AdminResources
{
    public static function all(): array
    {
        return [
            'menu' => [
                'model' => MenuItem::class,
                'label' => 'Menu Header',
                'singular' => 'menu',
                'order' => [['parent_id', 'asc'], ['sort_order', 'asc'], ['id', 'asc']],
                'search' => ['label'],
                'columns' => ['label' => 'Nama menu', 'parent_label' => 'Letak', 'target_label' => 'Tujuan', 'visibility_label' => 'Tampil'],
                'fields' => [
                    'label' => ['type' => 'text', 'label' => 'Nama menu', 'rules' => 'required|string|max:40'],
                    // Opsi dibuat saat formulir dibuka: all() juga dipanggil saat route didaftarkan.
                    'parent_id' => ['type' => 'select', 'label' => 'Letak', 'rules' => ['nullable', Rule::exists('menu_items', 'id')->whereNull('parent_id'), self::parentRule()],
                        'options' => fn () => ['' => 'Menu utama (tampil di header)'] + MenuItem::whereNull('parent_id')->orderBy('sort_order')->get()
                            ->mapWithKeys(fn ($m) => [$m->id => 'Submenu di bawah '.$m->label])->all()],
                    'page' => ['type' => 'select', 'label' => 'Halaman tujuan', 'options' => ['' => '— isi salah satu kolom di bawah —'] + MenuItem::PAGES, 'rules' => ['nullable', Rule::in(array_keys(MenuItem::PAGES))]],
                    'news_category' => ['type' => 'text', 'label' => 'Atau: kategori berita', 'rules' => 'nullable|string|max:40', 'hint' => 'Contoh: Non Akademik. Menu membuka daftar berita kategori itu, dan kategorinya bisa dipilih saat menulis berita. Mengalahkan pilihan halaman di atas.'],
                    'url' => ['type' => 'text', 'label' => 'Atau: alamat lain', 'rules' => 'nullable|required_without_all:page,news_category|string|max:500|starts_with:/,http://,https://', 'hint' => 'Contoh: https://spmbjatim.net'],
                    'visibility' => ['type' => 'select', 'label' => 'Tampil', 'options' => MenuItem::VISIBILITY, 'rules' => 'required|in:'.implode(',', array_keys(MenuItem::VISIBILITY)), 'default' => 'semua'],
                ],
            ],
            'prestasi' => [
                'model' => Achievement::class,
                'label' => 'Prestasi',
                'singular' => 'prestasi',
                'order' => [['year', 'desc'], ['achieved_on', 'desc'], ['rank', 'asc']],
                'search' => ['title', 'student_name', 'summary'],
                'columns' => ['image_url' => 'Foto', 'title' => 'Lomba', 'student_name' => 'Siswa', 'medal_label' => 'Peringkat', 'level' => 'Tingkat', 'date_label' => 'Waktu'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Nama lomba', 'rules' => 'required|string|max:255', 'section' => 'Informasi Lomba & Peraih'],
                    'student_name' => ['type' => 'text', 'label' => 'Nama siswa / tim', 'rules' => 'required|string|max:255', 'half' => true],
                    'student_class' => ['type' => 'text', 'label' => 'Kelas', 'rules' => 'nullable|string|max:60', 'half' => true, 'hint' => 'Contoh: XII-1 atau Tim Putri'],
                    'rank' => ['type' => 'select', 'label' => 'Urutan juara', 'options' => ['1' => 'Juara 1', '2' => 'Juara 2', '3' => 'Juara 3', '4' => 'Harapan / lainnya'], 'rules' => 'required|integer|between:1,4', 'half' => true],
                    'medal_label' => ['type' => 'text', 'label' => 'Label peringkat', 'rules' => 'required|string|max:60', 'half' => true, 'hint' => 'Contoh: Juara 1, Medali Emas, Juara Harapan'],
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(['Akademik', 'Olahraga', 'Seni & Media', 'Keagamaan', 'Non-Akademik']), 'rules' => 'required|string', 'half' => true],
                    'level' => ['type' => 'select', 'label' => 'Tingkat', 'options' => ['' => '— (belum dicatat)'] + self::opts(['Kota', 'Kabupaten', 'Kota/Kab', 'Terbuka', 'Provinsi', 'Nasional', 'Internasional']), 'rules' => 'nullable|string|max:40', 'half' => true],
                    'organizer' => ['type' => 'text', 'label' => 'Penyelenggara', 'rules' => 'nullable|string|max:255', 'hint' => 'Contoh: Dinas Pendidikan Provinsi Jawa Timur, Unisma'],
                    'year' => ['type' => 'number', 'label' => 'Tahun', 'rules' => 'required|integer|between:1960,2100', 'default' => (int) date('Y'), 'section' => 'Waktu & Dokumentasi', 'half' => true],
                    'achieved_on' => ['type' => 'date', 'label' => 'Tanggal lomba (opsional)', 'rules' => 'nullable|date', 'half' => true, 'hint' => 'Dipakai untuk urutan terbaru.'],
                    'date_label' => ['type' => 'text', 'label' => 'Teks waktu tampil', 'rules' => 'nullable|string|max:60', 'hint' => 'Contoh: 1–4 September 2026. Kosong = tampil tahun saja.'],
                    'image_url' => ['type' => 'image', 'label' => 'Foto dokumentasi', 'rules' => 'nullable', 'dir' => 'achievements'],
                    'summary' => ['type' => 'textarea', 'label' => 'Ringkasan singkat prestasi', 'rules' => 'nullable|string|max:400', 'section' => 'Ringkasan, Detail Lengkap & Sumber', 'hint' => 'Tampil singkat di daftar & jendela detail prestasi (1–2 kalimat).'],
                    'source_url' => ['type' => 'url', 'label' => 'Sumber berita (URL, opsional)', 'rules' => 'nullable|url|max:1000', 'hint' => 'Jika diisi, tombol "Baca selengkapnya di sumber" akan tampil di detail prestasi. Kosongkan jika input manual langsung dari admin.'],
                    'details' => ['type' => 'textarea', 'label' => 'Detail lengkap prestasi (opsional)', 'rules' => 'nullable|string|max:5000', 'tall' => true, 'hint' => 'Isi cerita lengkap, nama anggota tim, pembina, atau kronologi lomba — sangat berguna jika tidak menambahkan link sumber berita.'],
                ],
            ],
            'guru' => [
                'model' => Teacher::class,
                'label' => 'Pendidik',
                'singular' => 'pendidik',
                'order' => [['sort_order', 'asc'], ['name', 'asc']],
                'search' => ['name', 'role', 'nip'],
                'columns' => ['photo_url' => 'Foto', 'name' => 'Nama', 'role' => 'Jabatan / mapel', 'nip' => 'NIP', 'is_active' => 'Status'],
                'fields' => [
                    'name' => ['type' => 'text', 'label' => 'Nama lengkap & gelar', 'rules' => 'required|string|max:255'],
                    'role' => ['type' => 'text', 'label' => 'Jabatan / mata pelajaran', 'rules' => 'required|string|max:120', 'hint' => 'Contoh: Guru Bahasa Inggris, Kepala Sekolah'],
                    'nip' => ['type' => 'text', 'label' => 'NIP (opsional)', 'rules' => 'nullable|string|max:30', 'hint' => 'Tampil di kartu bila diisi.'],
                    'photo_url' => ['type' => 'image', 'label' => 'Foto (potret)', 'rules' => 'nullable', 'dir' => 'teachers'],
                    'motto' => ['type' => 'textarea', 'label' => 'Catatan pendidik (internal, tidak ditampilkan di kartu publik)', 'rules' => 'nullable|string|max:300', 'hint' => 'Disimpan internal untuk arsip; kartu publik tidak menampilkan motto seragam.'],
                    'staff_type' => ['type' => 'select', 'label' => 'Kelompok', 'options' => Teacher::STAFF_TYPES, 'rules' => 'required|in:pendidik,tendik', 'default' => 'pendidik'],
                    'is_active' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                    'is_sample' => ['type' => 'select', 'label' => 'Sumber data', 'options' => ['0' => 'Data resmi sekolah', '1' => 'Data contoh (tampil label "Data contoh")'], 'rules' => 'required|boolean', 'default' => 0],
                ],
            ],
            'pengumuman' => [
                'model' => Announcement::class,
                'label' => 'Pengumuman Sekolah',
                'singular' => 'pengumuman',
                'order' => [['is_pinned', 'desc'], ['published_at', 'desc'], ['id', 'desc']],
                'search' => ['title', 'body', 'category', 'audience'],
                'columns' => ['title' => 'Judul Pengumuman', 'category' => 'Kategori', 'audience' => 'Sasaran', 'published_at' => 'Tanggal', 'is_published' => 'Status'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Judul pengumuman', 'rules' => 'required|string|max:255', 'hint' => 'Contoh: Undangan Parenting Orang Tua Kelas XII, Pengambilan Rapor Semester Ganjil.'],
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(Announcement::CATEGORIES), 'rules' => 'required|string|max:60', 'default' => 'Umum'],
                    'audience' => ['type' => 'text', 'label' => 'Ditujukan kepada', 'rules' => 'required|string|max:120', 'hint' => 'Contoh: Orang Tua / Wali Murid, Seluruh Siswa, Kelas XII.'],
                    'published_at' => ['type' => 'date', 'label' => 'Tanggal pengumuman', 'rules' => 'required|date', 'default' => date('Y-m-d')],
                    'body' => ['type' => 'textarea', 'label' => 'Isi pengumuman', 'rules' => 'required|string|max:5000', 'hint' => 'Tulis informasi lengkap (waktu, tempat, ketentuan, dll.) agar langsung terbaca di papan pengumuman.'],
                    'attachment_url' => ['type' => 'file', 'label' => 'Lampiran surat edaran (opsional)', 'rules' => 'nullable', 'dir' => 'pengumuman', 'hint' => 'Bisa unggah PDF/gambar surat edaran resmi. Kosongkan bila tidak ada lampiran.'],
                    'link_url' => ['type' => 'url', 'label' => 'Link tautan / redirect (opsional)', 'rules' => 'nullable|url|max:500', 'hint' => 'Tempel URL jika pengumuman ini mengarah ke halaman lain (misal formulir, portal kelulusan, atau info resmi).'],
                    'is_pinned' => ['type' => 'select', 'label' => 'Prioritas tampilan', 'options' => ['0' => 'Normal', '1' => 'Sematkan paling atas (Penting)'], 'rules' => 'required|boolean', 'default' => 0],
                    'is_published' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di website', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                ],
            ],
            'agenda' => [
                'model' => Agenda::class,
                'label' => 'Agenda',
                'singular' => 'agenda',
                'order' => [['event_date', 'desc']],
                'search' => ['title', 'location'],
                'columns' => ['image_url' => 'Foto', 'title' => 'Kegiatan', 'event_date' => 'Tanggal', 'location' => 'Lokasi', 'category' => 'Kategori'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Nama kegiatan', 'rules' => 'required|string|max:255'],
                    'event_date' => ['type' => 'date', 'label' => 'Tanggal', 'rules' => 'required|date'],
                    'time_range' => ['type' => 'text', 'label' => 'Waktu', 'rules' => 'required|string|max:60', 'hint' => 'Contoh: 07.00 – 12.00 WIB'],
                    'location' => ['type' => 'text', 'label' => 'Lokasi', 'rules' => 'required|string|max:255'],
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(['Akademik', 'Kesiswaan', 'Ekstrakurikuler', 'SPMB', 'Upacara', 'Libur']), 'rules' => 'required|string'],
                    'description' => ['type' => 'textarea', 'label' => 'Keterangan', 'rules' => 'nullable|string|max:2000'],
                    'image_url' => ['type' => 'image', 'label' => 'Foto / poster kegiatan', 'rules' => 'nullable', 'dir' => 'agendas', 'hint' => 'Kosong = tampil logo sekolah.'],
                    'source_url' => ['type' => 'url', 'label' => 'Sumber jadwal (URL)', 'rules' => 'nullable|url|max:1000'],
                    'is_published' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Terverifikasi & tampil', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                    'is_sample' => ['type' => 'select', 'label' => 'Sumber data', 'options' => ['0' => 'Data resmi sekolah', '1' => 'Data contoh (tampil label "Data contoh")'], 'rules' => 'required|boolean', 'default' => 0],
                ],
            ],
            'dokumen' => [
                'model' => Document::class,
                'label' => 'Dokumen',
                'singular' => 'dokumen',
                'order' => [['section', 'asc'], ['sort_order', 'asc']],
                'search' => ['title', 'category'],
                'columns' => ['title' => 'Judul', 'section' => 'Bagian', 'year' => 'Tahun', 'is_active' => 'Status'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Judul dokumen', 'rules' => 'required|string|max:255'],
                    'section' => ['type' => 'select', 'label' => 'Tampil di', 'options' => Document::SECTIONS, 'rules' => 'required|in:'.implode(',', array_keys(Document::SECTIONS))],
                    'category' => ['type' => 'text', 'label' => 'Unit penerbit', 'rules' => 'nullable|string|max:120', 'hint' => 'Contoh: Kurikulum, Kesiswaan, Humas, Tata Usaha. Kesiswaan, Humas, dan Tata Usaha ikut tampil di halaman Program terkait.'],
                    'year' => ['type' => 'text', 'label' => 'Tahun', 'rules' => 'nullable|string|max:20', 'hint' => 'Contoh: 2026 atau 2026/2027'],
                    'file_path' => ['type' => 'file', 'label' => 'File dokumen', 'rules' => 'nullable', 'dir' => 'dokumen', 'hint' => 'Kosong = dokumen disembunyikan dari pusat unduhan. Bisa juga taruh PDF di public/dokumen/ lalu isi /dokumen/nama-file.pdf. Ukuran file dihitung otomatis.'],
                    'published_at' => ['type' => 'date', 'label' => 'Tanggal terbit', 'rules' => 'nullable|date'],
                    'is_active' => ['type' => 'select', 'label' => 'Status tampilan', 'options' => ['1' => 'Aktif (Tampil di website)', '0' => 'Nonaktif (Disembunyikan)'], 'rules' => 'nullable|boolean', 'default' => 1, 'half' => true],
                    'is_sample' => ['type' => 'select', 'label' => 'Sumber data', 'options' => ['0' => 'Data resmi sekolah', '1' => 'Data contoh (tampil label "Data contoh")'], 'rules' => 'required|boolean', 'default' => 0, 'half' => true],
                ],
            ],
            'slider-hero' => [
                'model' => HeroSlide::class,
                'label' => 'Foto Latar Beranda',
                'singular' => 'foto latar',
                'order' => [['id', 'asc']],
                'search' => ['title', 'caption'],
                'columns' => ['image_url' => 'Foto', 'title' => 'Judul', 'is_active' => 'Aktif'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Judul / deskripsi foto', 'rules' => 'required|string|max:255', 'hint' => 'Dipakai sebagai teks alternatif (alt) gambar latar beranda.'],
                    'image_url' => ['type' => 'image', 'label' => 'Foto latar hero (landscape)', 'rules' => 'required', 'dir' => 'hero', 'hint' => 'Gunakan foto horizontal (rasio 16:9 disarankan). Semua foto aktif akan tampil bergantian sebagai carousel di beranda.'],
                    'caption' => ['type' => 'text', 'label' => 'Keterangan singkat', 'rules' => 'required|string|max:160'],
                    'is_active' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di beranda', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                ],
            ],
            'galeri' => [
                'model' => Gallery::class,
                'label' => 'Galeri',
                'singular' => 'foto',
                'order' => [['taken_at', 'desc']],
                'search' => ['title', 'caption'],
                'columns' => ['image_url' => 'Foto', 'title' => 'Judul', 'category' => 'Kategori', 'taken_at' => 'Tanggal'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Judul', 'rules' => 'required|string|max:255'],
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(['Kegiatan', 'Prestasi', 'Adiwiyata', 'GTK', 'Ekstrakurikuler']), 'rules' => 'required|string'],
                    'caption' => ['type' => 'textarea', 'label' => 'Keterangan', 'rules' => 'nullable|string|max:1000'],
                    'image_url' => ['type' => 'image', 'label' => 'Foto', 'rules' => 'required', 'dir' => 'gallery'],
                    'grid_class' => ['type' => 'select', 'label' => 'Ukuran di beranda', 'options' => ['' => 'Normal', 'g1' => 'Besar (kiri)', 'g2' => 'Tinggi', 'g3' => 'Lebar', 'g5' => 'Lebar bawah'], 'rules' => 'nullable|in:g1,g2,g3,g5'],
                    'taken_at' => ['type' => 'date', 'label' => 'Tanggal foto', 'rules' => 'nullable|date'],
                ],
            ],
            'sarpras' => [
                'model' => Facility::class,
                'label' => 'Sarana & Prasarana',
                'singular' => 'fasilitas',
                'order' => [['id', 'asc']],
                'search' => ['name', 'description'],
                'columns' => ['photo_url' => 'Foto', 'name' => 'Fasilitas', 'quantity' => 'Jumlah', 'is_active' => 'Status'],
                'fields' => [
                    'name' => ['type' => 'text', 'label' => 'Nama fasilitas', 'rules' => 'required|string|max:255', 'section' => 'Detail Fasilitas', 'half' => true],
                    'quantity' => ['type' => 'text', 'label' => 'Jumlah / kapasitas (opsional)', 'rules' => 'nullable|string|max:80', 'half' => true, 'hint' => 'Contoh: 30 ruang, 2 lapangan. Kosong = tidak ditampilkan.'],
                    'description' => ['type' => 'textarea', 'label' => 'Deskripsi singkat', 'rules' => 'required|string|max:1000'],
                    'photo_url' => ['type' => 'image', 'label' => 'Foto fasilitas (opsional)', 'rules' => 'nullable', 'dir' => 'sarpras', 'section' => 'Dokumentasi & Status'],
                    'is_active' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di website', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                ],
            ],
            'struktur' => [
                'model' => OrgMember::class,
                'label' => 'Struktur Organisasi',
                'singular' => 'jabatan',
                'order' => [['id', 'asc']],
                'search' => ['position', 'name'],
                'columns' => ['position' => 'Jabatan', 'name' => 'Nama Pejabat', 'group_label' => 'Tingkat', 'is_active' => 'Status'],
                'fields' => [
                    'group_key' => ['type' => 'select', 'label' => 'Kelompok di bagan', 'options' => OrgMember::GROUPS, 'rules' => 'required|in:'.implode(',', array_keys(OrgMember::GROUPS)), 'default' => 'wakil', 'half' => true],
                    'is_active' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di bagan', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1, 'half' => true],
                    'position' => ['type' => 'text', 'label' => 'Nama jabatan', 'rules' => 'required|string|max:160', 'hint' => 'Contoh: Waka Kurikulum, Kepala Tata Usaha.'],
                    'name' => ['type' => 'text', 'label' => 'Nama pejabat (opsional)', 'rules' => 'nullable|string|max:255', 'hint' => 'Kosongkan jika belum diisi; kotak bagan cukup menampilkan jabatan.'],
                ],
            ],
            'sejarah' => [
                'model' => HistoryMilestone::class,
                'label' => 'Timeline Sejarah',
                'singular' => 'tonggak sejarah',
                'order' => [['id', 'asc']],
                'search' => ['year_label', 'title', 'description'],
                'columns' => ['year_label' => 'Tahun', 'title' => 'Tonggak Sejarah', 'description' => 'Ringkasan'],
                'fields' => [
                    'year_label' => ['type' => 'text', 'label' => 'Tahun / periode', 'rules' => 'required|string|max:60', 'half' => true, 'hint' => 'Contoh: 1981, 7 Maret 1997, Kini'],
                    'title' => ['type' => 'text', 'label' => 'Judul peristiwa', 'rules' => 'required|string|max:255', 'half' => true],
                    'description' => ['type' => 'textarea', 'label' => 'Uraian peristiwa', 'rules' => 'required|string|max:2000'],
                    'source_url' => ['type' => 'url', 'label' => 'Sumber rujukan (URL, opsional)', 'rules' => 'nullable|url|max:500'],
                ],
            ],
            'layanan-alumni' => [
                'model' => AlumniService::class,
                'label' => 'Layanan Alumni',
                'singular' => 'layanan alumni',
                'order' => [['id', 'asc']],
                'search' => ['title'],
                'columns' => ['title' => 'Nama Layanan', 'is_active' => 'Status'],
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'Nama layanan', 'rules' => 'required|string|max:255', 'hint' => 'Contoh: Legalisir ijazah, Pengambilan ijazah.'],
                    'requirements' => ['type' => 'lines', 'label' => 'Persyaratan', 'rules' => 'required|string', 'hint' => 'Satu persyaratan per baris.'],
                    'steps' => ['type' => 'lines', 'label' => 'Alur layanan', 'rules' => 'required|string', 'hint' => 'Satu langkah per baris.'],
                    'is_sample' => ['type' => 'select', 'label' => 'Label prosedur', 'options' => ['0' => 'SOP resmi sekolah', '1' => 'Contoh prosedur (tampil label)'], 'rules' => 'required|boolean', 'default' => 0, 'half' => true],
                    'is_active' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di website', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1, 'half' => true],
                ],
            ],
            'ekskul' => [
                'model' => Extracurricular::class,
                'label' => 'Ekstrakurikuler',
                'singular' => 'ekskul',
                'order' => [['sort_order', 'asc'], ['name', 'asc']],
                'search' => ['name', 'coach'],
                'columns' => ['image_url' => 'Foto', 'name' => 'Nama', 'category' => 'Kategori', 'schedule' => 'Jadwal'],
                'fields' => [
                    'name' => ['type' => 'text', 'label' => 'Nama ekskul', 'rules' => 'required|string|max:255'],
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(['Olahraga', 'Keagamaan', 'Seni & Budaya', 'Media & Teknologi', 'Ilmiah', 'Kepemimpinan']), 'rules' => 'required|string'],
                    'image_url' => ['type' => 'image', 'label' => 'Foto kegiatan', 'rules' => 'nullable', 'dir' => 'extracurriculars', 'hint' => 'Pakai foto asli kegiatan ekskul ini. Kosong = sampul ikon.'],
                    'schedule' => ['type' => 'text', 'label' => 'Jadwal latihan', 'rules' => 'nullable|string|max:120'],
                    'coach' => ['type' => 'text', 'label' => 'Pembina / pelatih', 'rules' => 'nullable|string|max:120'],
                    'description' => ['type' => 'textarea', 'label' => 'Deskripsi', 'rules' => 'required|string|max:2000'],
                    'achievement_highlight' => ['type' => 'text', 'label' => 'Prestasi unggulan', 'rules' => 'nullable|string|max:255'],
                ],
            ],
            'jalur-spmb' => [
                'model' => SpmbTrack::class,
                'label' => 'Jalur SPMB',
                'singular' => 'jalur',
                'order' => [['quota_percent', 'desc']],
                'search' => ['name'],
                'columns' => ['name' => 'Jalur', 'quota_percent' => 'Kuota %', 'quota_seats' => 'Kursi', 'schedule' => 'Jadwal'],
                'fields' => [
                    'code' => ['type' => 'text', 'label' => 'Kode', 'rules' => 'required|alpha_dash|max:60|unique:spmb_tracks,code,{id}', 'hint' => 'Huruf kecil tanpa spasi, contoh: domisili. Dipakai simulator SPMB.'],
                    'name' => ['type' => 'text', 'label' => 'Nama jalur', 'rules' => 'required|string|max:255'],
                    'quota_percent' => ['type' => 'number', 'label' => 'Kuota (%)', 'rules' => 'required|integer|between:0,100'],
                    'quota_seats' => ['type' => 'number', 'label' => 'Jumlah kursi', 'rules' => 'required|integer|min:0'],
                    'schedule' => ['type' => 'text', 'label' => 'Jadwal pendaftaran', 'rules' => 'required|string|max:120'],
                    'min_score_info' => ['type' => 'text', 'label' => 'Dasar seleksi', 'rules' => 'required|string|max:255'],
                    'description' => ['type' => 'textarea', 'label' => 'Deskripsi', 'rules' => 'required|string|max:2000'],
                    'requirements' => ['type' => 'lines', 'label' => 'Persyaratan', 'rules' => 'required|string', 'hint' => 'Satu syarat per baris.'],
                ],
            ],
            'ppid-masuk' => [
                'model' => InformationRequest::class,
                'label' => 'Permohonan PPID',
                'singular' => 'permohonan',
                'creatable' => false,
                'order' => [['created_at', 'desc']],
                'search' => ['ticket', 'name', 'details'],
                'columns' => ['ticket' => 'Tiket', 'name' => 'Pemohon', 'status' => 'Status', 'created_at' => 'Masuk'],
                'fields' => [
                    'ticket' => ['type' => 'readonly', 'label' => 'Nomor tiket'],
                    'name' => ['type' => 'readonly', 'label' => 'Nama'],
                    'nik' => ['type' => 'readonly', 'label' => 'NIK'],
                    'email' => ['type' => 'readonly', 'label' => 'Email'],
                    'whatsapp' => ['type' => 'readonly', 'label' => 'WhatsApp', 'whatsapp' => true],
                    'details' => ['type' => 'readonly', 'label' => 'Rincian informasi'],
                    'purpose' => ['type' => 'readonly', 'label' => 'Tujuan penggunaan'],
                    'status' => ['type' => 'select', 'label' => 'Status', 'options' => self::opts(InformationRequest::STATUSES), 'rules' => 'required|in:'.implode(',', InformationRequest::STATUSES)],
                    'admin_note' => ['type' => 'textarea', 'label' => 'Catatan petugas (internal)', 'rules' => 'nullable|string|max:2000'],
                ],
            ],
            'pengaduan' => [
                'model' => Complaint::class,
                'label' => 'Pengaduan',
                'singular' => 'pengaduan',
                'creatable' => false,
                'order' => [['created_at', 'desc']],
                'search' => ['ticket', 'body', 'name'],
                'columns' => ['ticket' => 'Tiket', 'category' => 'Kategori', 'status' => 'Status', 'created_at' => 'Masuk'],
                'fields' => [
                    'ticket' => ['type' => 'readonly', 'label' => 'Nomor tiket'],
                    'category' => ['type' => 'readonly', 'label' => 'Kategori'],
                    'body' => ['type' => 'readonly', 'label' => 'Isi aduan'],
                    'attachment_path' => ['type' => 'readonly', 'label' => 'Lampiran', 'download' => 'admin.complaint.attachment'],
                    'name' => ['type' => 'readonly', 'label' => 'Nama (kosong = anonim)'],
                    'contact' => ['type' => 'readonly', 'label' => 'Kontak'],
                    'status' => ['type' => 'select', 'label' => 'Status (terlihat pelapor lewat nomor tiket)', 'options' => self::opts(Complaint::STATUSES), 'rules' => 'required|in:'.implode(',', Complaint::STATUSES)],
                    'admin_note' => ['type' => 'textarea', 'label' => 'Catatan tindak lanjut (internal)', 'rules' => 'nullable|string|max:2000'],
                ],
            ],
            'tracer-study' => [
                'model' => TracerResponse::class,
                'label' => 'Tracer Study',
                'singular' => 'respons',
                'creatable' => false,
                'order' => [['created_at', 'desc']],
                'search' => ['name', 'institution', 'city'],
                'columns' => ['name' => 'Nama', 'graduation_year' => 'Lulus', 'status' => 'Status', 'institution' => 'Institusi', 'created_at' => 'Masuk'],
                'fields' => [
                    'name' => ['type' => 'readonly', 'label' => 'Nama'],
                    'graduation_year' => ['type' => 'readonly', 'label' => 'Tahun lulus'],
                    'status' => ['type' => 'readonly', 'label' => 'Status'],
                    'institution' => ['type' => 'readonly', 'label' => 'Institusi / tempat kerja'],
                    'city' => ['type' => 'readonly', 'label' => 'Kota'],
                    'contact' => ['type' => 'readonly', 'label' => 'Kontak (bila bersedia dihubungi)'],
                    'testimonial' => ['type' => 'readonly', 'label' => 'Testimoni'],
                ],
            ],
            'inbox-spmb' => [
                'model' => SpmbInquiry::class,
                'label' => 'Inbox SPMB',
                'singular' => 'pertanyaan',
                'creatable' => false,
                'order' => [['created_at', 'desc']],
                'search' => ['name', 'school_origin', 'question'],
                'columns' => ['name' => 'Nama', 'school_origin' => 'Asal sekolah', 'track_interest' => 'Jalur', 'status' => 'Status', 'created_at' => 'Masuk'],
                'fields' => [
                    'name' => ['type' => 'readonly', 'label' => 'Nama'],
                    'school_origin' => ['type' => 'readonly', 'label' => 'Asal sekolah'],
                    'whatsapp' => ['type' => 'readonly', 'label' => 'WhatsApp', 'whatsapp' => true],
                    'track_interest' => ['type' => 'readonly', 'label' => 'Jalur diminati'],
                    'question' => ['type' => 'readonly', 'label' => 'Pertanyaan'],
                    'status' => ['type' => 'select', 'label' => 'Status', 'options' => self::opts(['Baru', 'Diproses', 'Selesai']), 'rules' => 'required|in:Baru,Diproses,Selesai'],
                ],
            ],
            'faq' => [
                'model' => Faq::class,
                'label' => 'Tanya Jawab (FAQ)',
                'singular' => 'pertanyaan FAQ',
                'order' => [['id', 'asc']],
                'search' => ['category', 'question', 'answer'],
                'columns' => ['category' => 'Kategori', 'question' => 'Pertanyaan', 'is_published' => 'Status'],
                'fields' => [
                    'category' => ['type' => 'select', 'label' => 'Kategori', 'options' => self::opts(Faq::CATEGORIES), 'rules' => 'required|string|max:60', 'default' => 'Pendaftaran SPMB'],
                    'question' => ['type' => 'text', 'label' => 'Pertanyaan', 'rules' => 'required|string|max:255', 'hint' => 'Tulis pertanyaan singkat yang sering diajukan calon siswa, orang tua, atau masyarakat.'],
                    'answer' => ['type' => 'textarea', 'label' => 'Jawaban', 'rules' => 'required|string|max:3000', 'hint' => 'Tulis jawaban yang jelas, informatif, dan mudah dipahami.'],
                    'is_published' => ['type' => 'select', 'label' => 'Status', 'options' => ['1' => 'Tampil di halaman FAQ', '0' => 'Disembunyikan'], 'rules' => 'required|boolean', 'default' => 1],
                ],
            ],
            'kotak-pertanyaan' => [
                'model' => QuestionBoxMessage::class,
                'label' => 'Kotak Pertanyaan',
                'singular' => 'pesan',
                'creatable' => false,
                'order' => [['created_at', 'desc']],
                'search' => ['ticket', 'name', 'email', 'category', 'message'],
                'columns' => ['ticket' => 'Tiket', 'type' => 'Jenis', 'name' => 'Pengirim', 'category' => 'Kategori', 'status' => 'Status', 'created_at' => 'Masuk'],
                'fields' => [
                    'ticket' => ['type' => 'readonly', 'label' => 'Nomor tiket'],
                    'type' => ['type' => 'readonly', 'label' => 'Jenis pesan'],
                    'name' => ['type' => 'readonly', 'label' => 'Nama lengkap'],
                    'whatsapp' => ['type' => 'readonly', 'label' => 'WhatsApp', 'whatsapp' => true],
                    'email' => ['type' => 'readonly', 'label' => 'Email'],
                    'category' => ['type' => 'readonly', 'label' => 'Kategori'],
                    'message' => ['type' => 'readonly', 'label' => 'Pesan / pertanyaan'],
                    'status' => ['type' => 'select', 'label' => 'Status', 'options' => self::opts(QuestionBoxMessage::STATUSES), 'rules' => 'required|in:'.implode(',', QuestionBoxMessage::STATUSES)],
                    'admin_note' => ['type' => 'textarea', 'label' => 'Catatan tindak lanjut (internal)', 'rules' => 'nullable|string|max:2000'],
                ],
            ],
        ];
    }

    public static function get(string $key): array
    {
        $all = self::all();
        abort_unless(isset($all[$key]), 404);

        return $all[$key] + ['key' => $key, 'creatable' => true];
    }

    private static function parentRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            $id = (int) request()->route('id');
            if ($id && (int) $value === $id) {
                $fail('Menu tidak bisa diletakkan di bawah dirinya sendiri.');
            } elseif ($id && MenuItem::where('parent_id', $id)->exists()) {
                $fail('Menu ini masih punya submenu. Pindahkan submenunya dulu.');
            }
        };
    }

    private static function opts(array $values): array
    {
        return array_combine($values, $values);
    }
}
