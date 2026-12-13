@extends('admin.layout')

@section('title', 'Beranda & Statistik')

@section('content')
<div class="stack">
    <div class="pagetitle">
        <div>
            <h1 class="pagetitle__title">Konten Beranda, Statistik &amp; Layanan Digital</h1>
            <p class="pagetitle__subtitle">Ubah teks utama Hero beranda, stempel SPMB, angka statistik sekolah, serta URL E-Learning, CBT, dan PPID Dindik.</p>
        </div>
        <div class="pagetitle__action">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn adm-btn--ghost">
                <x-admin.icon name="external" :size="18" />Lihat Beranda
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.home-content.update') }}" class="stack">
        @csrf
        @method('PUT')

        <!-- 1. Teks Hero & Stempel -->
        <section class="app-card">
            <div class="card-pad grid2">
                <h2 class="form-section span-all">Teks Hero &amp; Stempel Beranda</h2>

                <div class="field span-all">
                    <label for="hero_title">Judul utama Hero <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $values['hero_title']) }}" required maxlength="120">
                    @error('hero_title')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field span-all">
                    <label for="hero_subtitle">Deskripsi singkat Hero <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <textarea id="hero_subtitle" name="hero_subtitle" rows="2" required maxlength="500" style="min-height:84px">{{ old('hero_subtitle', $values['hero_subtitle']) }}</textarea>
                    @error('hero_subtitle')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field span-all">
                    <label class="check">
                        <input type="hidden" name="hero_stamp_show" value="0">
                        <input type="checkbox" name="hero_stamp_show" value="1" @checked(old('hero_stamp_show', $values['hero_stamp_show']) !== '0')>
                        <span>
                            <strong>Tampilkan stempel kuning bulat di pojok kanan atas Hero</strong>
                            <span class="hint" style="display:block;margin-top:2px">Hilangkan centang jika pendaftaran SPMB sedang tidak dibuka.</span>
                        </span>
                    </label>
                </div>

                <div class="field">
                    <label for="hero_stamp_top">Baris atas stempel</label>
                    <input id="hero_stamp_top" type="text" name="hero_stamp_top" value="{{ old('hero_stamp_top', $values['hero_stamp_top']) }}" maxlength="40" placeholder="Pendaftaran">
                </div>
                <div class="field">
                    <label for="hero_stamp_main">Baris tengah stempel (opsional)</label>
                    <input id="hero_stamp_main" type="text" name="hero_stamp_main" value="{{ old('hero_stamp_main', $values['hero_stamp_main']) }}" maxlength="40" placeholder="Kosong = otomatis ikut Tahun SPMB (SPMB {{ \App\Support\Sekolah::spmbConfig()['tahun'] }})">
                </div>
                <div class="field span-all" style="margin-bottom:0">
                    <label for="hero_stamp_bottom">Baris bawah stempel</label>
                    <input id="hero_stamp_bottom" type="text" name="hero_stamp_bottom" value="{{ old('hero_stamp_bottom', $values['hero_stamp_bottom']) }}" maxlength="40" placeholder="segera dibuka">
                </div>
            </div>
        </section>

        <!-- 1b. Video Profil Sekolah (Beranda) -->
        <section class="app-card">
            <div class="card-pad grid2">
                <h2 class="form-section span-all">Video Profil Sekolah (Beranda)</h2>
                <p class="hint span-all" style="margin:-10px 0 14px">Menampilkan bagian pengenalan profil sekolah beserta pemutar video YouTube di halaman Beranda. Tempel link YouTube (watch / youtu.be / shorts) agar otomatis tampil sebagai pemutar video.</p>

                <div class="field span-all">
                    <label class="check">
                        <input type="hidden" name="home_video_enabled" value="0">
                        <input type="checkbox" name="home_video_enabled" value="1" @checked(old('home_video_enabled', $values['home_video_enabled']) !== '0')>
                        <span>
                            <strong>Tampilkan bagian Video Profil Sekolah di Beranda</strong>
                            <span class="hint" style="display:block;margin-top:2px">Hilangkan centang jika ingin menyembunyikan bagian ini sementara.</span>
                        </span>
                    </label>
                </div>

                <div class="field">
                    <label for="home_video_badge">Label kecil (badge)</label>
                    <input id="home_video_badge" type="text" name="home_video_badge" value="{{ old('home_video_badge', $values['home_video_badge']) }}" maxlength="60" placeholder="Video Profil Sekolah">
                </div>

                <div class="field">
                    <label for="home_video_url">URL Video YouTube</label>
                    <input id="home_video_url" type="url" name="home_video_url" value="{{ old('home_video_url', $values['home_video_url']) }}" maxlength="500" placeholder="https://www.youtube.com/watch?v=...">
                    <div class="hint">Kosongkan bila belum ada video — akan tampil kartu pratinjau foto sekolah menuju halaman Profil / YouTube.</div>
                    @error('home_video_url')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field span-all">
                    <label for="home_video_title">Judul bagian profil</label>
                    <input id="home_video_title" type="text" name="home_video_title" value="{{ old('home_video_title', $values['home_video_title']) }}" maxlength="160" placeholder="Mengenal Lebih Dekat Profil SMAN 1 Kota Mojokerto">
                </div>

                <div class="field span-all">
                    <label for="home_video_description">Deskripsi singkat</label>
                    <textarea id="home_video_description" name="home_video_description" rows="2" maxlength="600" style="min-height:84px">{{ old('home_video_description', $values['home_video_description']) }}</textarea>
                </div>

                <div class="field" style="margin-bottom:0">
                    <label for="home_video_channel">Nama channel YouTube</label>
                    <input id="home_video_channel" type="text" name="home_video_channel" value="{{ old('home_video_channel', $values['home_video_channel']) }}" maxlength="120" placeholder="Official YouTube SMAN 1 Kota Mojokerto">
                </div>

                <div class="field" style="margin-bottom:0">
                    <label for="home_video_caption">Keterangan bawah channel</label>
                    <input id="home_video_caption" type="text" name="home_video_caption" value="{{ old('home_video_caption', $values['home_video_caption']) }}" maxlength="120" placeholder="Tonton di YouTube · Resolusi HD">
                </div>
            </div>
        </section>

        <!-- 2. URL Layanan Digital -->
        <section class="app-card">
            <div class="card-pad grid2">
                <h2 class="form-section span-all">URL Layanan Digital Sekolah</h2>
                <p class="hint span-all" style="margin:-10px 0 14px">Jika diisi, tombol di halaman Kurikulum &amp; PPID langsung mengarah ke alamat resmi ini. Jika kosong, tetap tampil sebagai tampilan demo.</p>

                <div class="field">
                    <label for="elearning_url">URL E-Learning / LMS</label>
                    <input id="elearning_url" type="url" name="elearning_url" value="{{ old('elearning_url', $elearningUrl) }}" placeholder="https://elearning.sman1mojokerto.sch.id">
                    @error('elearning_url')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <label for="cbt_url">URL Portal Ujian CBT</label>
                    <input id="cbt_url" type="url" name="cbt_url" value="{{ old('cbt_url', $cbtUrl) }}" placeholder="https://cbt.sman1mojokerto.sch.id">
                    @error('cbt_url')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="field span-all" style="margin-bottom:0">
                    <label for="ppid_dindik_url">URL PPID Dinas Pendidikan Prov. Jawa Timur</label>
                    <input id="ppid_dindik_url" type="url" name="ppid_dindik_url" value="{{ old('ppid_dindik_url', $ppidUrl) }}" placeholder="https://ppid.dindik.jatimprov.go.id">
                    @error('ppid_dindik_url')<div class="err">{{ $message }}</div>@enderror
                </div>
            </div>
        </section>

        <!-- 3. Statistik Smansa dalam Angka -->
        <section class="app-card tablelist">
            <div class="card-pad" style="padding-bottom:12px">
                <h2 class="card-title">Statistik "Smansa dalam Angka"</h2>
                <p class="card-sub">Kosongkan kolom <strong>Nilai</strong> bila angka tersebut tidak ingin ditampilkan di beranda.</p>
            </div>
            <div class="tablelist__scroll">
                <table>
                    <thead>
                        <tr>
                            <th style="width:150px">Nilai / Angka</th>
                            <th>Label Tampil</th>
                            <th style="width:160px">Tahun / Keterangan</th>
                            <th>Sumber Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statsRows as $key => $row)
                            <tr>
                                <td><input type="text" name="stats[{{ $key }}][nilai]" value="{{ old("stats.{$key}.nilai", $row['nilai']) }}" placeholder="Kosong = sembunyi"></td>
                                <td><input type="text" name="stats[{{ $key }}][label]" value="{{ old("stats.{$key}.label", $row['label']) }}"></td>
                                <td><input type="text" name="stats[{{ $key }}][tahun]" value="{{ old("stats.{$key}.tahun", $row['tahun']) }}" placeholder="Data 2026"></td>
                                <td><input type="text" name="stats[{{ $key }}][sumber]" value="{{ old("stats.{$key}.sumber", $row['sumber']) }}" placeholder="Dapodik"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="form-footer">
                <button type="submit" class="adm-btn adm-btn--normal">Simpan semua perubahan Beranda</button>
            </div>
        </section>
    </form>
</div>
@endsection
