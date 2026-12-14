<div class="surface-card">
    <span class="src">Layanan lain</span>
    <h3 style="margin-top:10px">Pilih layanan yang sesuai</h3>
    <ul class="service-links">
        @if(\App\Models\Setting::ppidEnabled())
        <li><a href="{{ route('ppid') }}"><b>PPID &amp; informasi publik</b><span>Permintaan dokumen atau data sekolah</span></a></li>
        @endif
        <li><a href="{{ route('pengaduan') }}"><b>Pengaduan &amp; aspirasi</b><span>Keluhan, laporan perundungan, atau saran; boleh anonim</span></a></li>
        <li><a href="{{ route('alumni') }}"><b>Layanan alumni</b><span>Legalisir ijazah, surat keterangan, dan tracer study</span></a></li>
        <li><a href="{{ route('spmb') }}#helpdesk"><b>Helpdesk SPMB</b><span>Pertanyaan pendaftaran siswa baru</span></a></li>
    </ul>
</div>
