{{--
    Tampilan demo E-Learning & CBT (mockup statis, tanpa backend). Dibuka oleh tombol [data-open-dialog].
    Saat implementasi, tombol diganti tautan ke sistem sekolah lewat config sekolah.layanan_digital.
--}}
<dialog class="demo-dialog" id="demo-elearning" aria-labelledby="demo-elearning-title">
    <div class="demo-head">
        <div>
            <span class="demo-badge">Tampilan demo</span>
            <h2 id="demo-elearning-title">E-Learning: dashboard siswa</h2>
            <p>Tersambung ke sistem sekolah saat implementasi. Data di bawah adalah contoh.</p>
        </div>
        <form method="dialog"><button class="demo-close" aria-label="Tutup demo E-Learning">&times;</button></form>
    </div>

    <div class="mock-app">
        <aside class="mock-nav" aria-label="Menu contoh">
            <b class="mock-logo">LMS Smansa</b>
            <span class="is-active">Beranda</span><span>Kelas saya</span><span>Tugas</span><span>Nilai</span><span>Pesan</span>
        </aside>
        <div class="mock-main">
            <div class="mock-top">
                <div><small>Selamat pagi,</small><b>Siswa Contoh · XI-3</b></div>
                <span class="mock-avatar" aria-hidden="true">SC</span>
            </div>
            <div class="mock-grid">
                <section class="mock-card">
                    <h3>Tugas mendatang</h3>
                    <ul class="mock-list">
                        <li><span class="mock-dot is-red"></span><div><b>Laporan praktikum gerak parabola</b><small>Fisika · tenggat besok, 23.59</small></div></li>
                        <li><span class="mock-dot is-sun"></span><div><b>Latihan soal barisan & deret</b><small>Matematika · tenggat Jumat</small></div></li>
                        <li><span class="mock-dot"></span><div><b>Esai teks eksplanasi</b><small>Bahasa Indonesia · tenggat Senin</small></div></li>
                    </ul>
                </section>
                <section class="mock-card">
                    <h3>Pengumuman kelas</h3>
                    <p class="mock-note"><b>Wali kelas XI-3:</b> Materi remedial PAS diunggah di kelas Matematika. Kerjakan sebelum pembagian rapor.</p>
                </section>
                <section class="mock-card mock-wide">
                    <h3>Kelas saya</h3>
                    <ul class="mock-classes">
                        @foreach([['Matematika', 82], ['Fisika', 64], ['Bahasa Indonesia', 90], ['Informatika', 71]] as [$mapel, $pct])
                        <li><b>{{ $mapel }}</b><small>Progres materi {{ $pct }}%</small><span class="mock-bar"><span style="width: {{ $pct }}%"></span></span></li>
                        @endforeach
                    </ul>
                </section>
            </div>
        </div>
    </div>
</dialog>

<dialog class="demo-dialog" id="demo-cbt" aria-labelledby="demo-cbt-title">
    <div class="demo-head">
        <div>
            <span class="demo-badge">Tampilan demo</span>
            <h2 id="demo-cbt-title">Ruang ujian CBT</h2>
            <p>Tersambung ke sistem sekolah saat implementasi. Soal di bawah adalah contoh.</p>
        </div>
        <form method="dialog"><button class="demo-close" aria-label="Tutup demo CBT">&times;</button></form>
    </div>

    <div class="mock-exam">
        <div class="mock-exam-bar">
            <div><b>PAS Ganjil · Matematika · Kelas XI</b><small>Peserta: Siswa Contoh · Ruang Lab CBT 2</small></div>
            <span class="mock-timer" aria-label="Sisa waktu 58 menit 12 detik">58:12</span>
        </div>
        <div class="mock-exam-body">
            <fieldset class="mock-question">
                <legend><span>Soal 7 dari 20</span>Suku ke-5 dan suku ke-9 sebuah barisan aritmetika berturut-turut 22 dan 38. Berapakah suku ke-20?</legend>
                @foreach(['A' => '78', 'B' => '80', 'C' => '82', 'D' => '84', 'E' => '86'] as $key => $opt)
                <label class="mock-option"><input type="radio" name="demo-q7" value="{{ $key }}" @checked($key === 'C')><span>{{ $key }}</span>{{ $opt }}</label>
                @endforeach
                <div class="mock-actions">
                    <button type="button" class="btn btn-outline">&larr; Sebelumnya</button>
                    <button type="button" class="btn btn-sun">Ragu-ragu</button>
                    <button type="button" class="btn btn-ink">Berikutnya &rarr;</button>
                </div>
            </fieldset>
            <div class="mock-numbers" aria-label="Navigasi nomor soal (contoh)">
                <b>Nomor soal</b>
                <ol>
                    @for($i = 1; $i <= 20; $i++)
                    <li class="{{ $i === 4 ? 'is-flag' : ($i < 7 ? 'is-done' : ($i === 7 ? 'is-current' : '')) }}">{{ $i }}</li>
                    @endfor
                </ol>
                <p><span class="mock-key is-done"></span>Terjawab <span class="mock-key is-flag"></span>Ragu <span class="mock-key"></span>Belum</p>
            </div>
        </div>
    </div>
</dialog>
