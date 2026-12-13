<section id="pimpinan" style="background:var(--sky)">
    <div class="wrap">
        @php
            $principalPhoto = trim((string) ($stats['principal_photo'] ?? '')) ?: '/images/kepala-sekolah.webp';
            $principalName = trim((string) ($stats['principal_name'] ?? '')) ?: config('sekolah.kepala_sekolah.nama');
            $principalRole = trim((string) ($stats['principal_role'] ?? '')) ?: config('sekolah.kepala_sekolah.jabatan');
            $principalParagraphs = filled($stats['principal_message'] ?? '')
                ? preg_split('/\R{2,}/', trim($stats['principal_message']))
                : config('sekolah.kepala_sekolah.draf_sambutan');
        @endphp
        <div class="welcome welcome-principal" style="background:transparent;padding:0">
            <div class="wrap" style="padding:0">
                <figure data-reveal>
                    <img src="{{ $principalPhoto }}" alt="Foto {{ $principalName }}, {{ $principalRole }}" loading="lazy" width="800" height="1427">
                </figure>
                <div data-reveal style="--d: 120ms">
                    <span class="eyebrow eyebrow-type" data-typewriter="Sambutan Kepala Sekolah" aria-label="Sambutan Kepala Sekolah">
                        <span class="type-text">Sambutan Kepala Sekolah</span><span class="type-cursor" aria-hidden="true"></span>
                    </span>
                    <h2 style="margin-top:8px">Pendidikan bermutu yang berakar pada karakter &amp; lingkungan</h2>
                    @foreach($principalParagraphs as $paragraph)
                        <p style="margin-top:14px;color:var(--muted)">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                    <cite style="margin-top:18px">{{ $principalName }}<span>{{ $principalRole }}</span></cite>
                    <a href="{{ route('guru') }}" class="btn btn-ink" style="margin-top:22px">Kenali para pendidik Smansa &rarr;</a>
                </div>
            </div>
        </div>

        <div class="principals" data-reveal>
            <h3>Kepala sekolah dari masa ke masa</h3>
            <ol>
                @foreach($principals as [$name, $period])
                <li class="{{ $loop->last ? 'is-current' : '' }}"><b>{{ $name }}</b><span>{{ $period }}</span></li>
                @endforeach
            </ol>
            <p class="source-note">Sumber: <a href="{{ $bab2 }}" target="_blank" rel="noopener">dokumen profil sekolah</a> (hingga 2011), <a href="{{ $radarSnbp }}" target="_blank" rel="noopener">Radar Mojokerto</a> (2023–2025), dan situs resmi sekolah (2025–kini). Rentang jabatan 2011–2023 dilengkapi dari arsip sekolah.</p>
        </div>
    </div>
</section>

<section id="struktur">
    <div class="wrap">
        <div class="head" data-reveal>
            <div>
                <span class="eyebrow">Organisasi sekolah</span>
                <h2>Struktur organisasi</h2>
                <p class="lead">Kepala sekolah dibantu unsur tata usaha, komite, para wakil kepala sekolah, dan koordinator bidang.</p>
            </div>
        </div>
        @include('partials.org-chart')
    </div>
</section>

<section id="visi-misi">
    <div class="wrap">
        <div class="vision" data-reveal>
            <span class="eyebrow">Visi sekolah</span>
            <blockquote>{{ $visi }}</blockquote>
        </div>
        <div class="head" data-reveal style="margin-top:48px">
            <h2>Misi Smansa</h2>
        </div>
        <ol class="misi-list">
            @foreach($misi as $m)
            <li data-reveal style="--d: {{ ($loop->index % 2) * 80 }}ms">{{ $m }}</li>
            @endforeach
        </ol>
        <p class="source-note">Sumber: <a href="https://sman1mojokerto.sch.id/visi-misi/" target="_blank" rel="noopener">sman1mojokerto.sch.id/visi-misi</a></p>
    </div>
</section>

<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head" data-reveal>
            <h2>Data pokok sekolah</h2>
        </div>
        <div class="grid-2">
            <div class="surface-card" style="background:var(--paper)" data-reveal>
                <h3>Identitas sekolah</h3>
                <ul class="list" style="margin-top:14px">
                    <li style="grid-template-columns:160px 1fr"><span>Nama sekolah</span><b>{{ config('sekolah.identitas.nama') }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>NPSN</span><b>{{ $stats['npsn'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Akreditasi</span><b>{{ $stats['accreditation'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Status</span><b>Negeri</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Kurikulum</span><b>Kurikulum Merdeka</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Alamat</span><b>{{ $stats['address'] }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Telepon</span><b><a href="tel:{{ config('sekolah.kontak.telepon_link') }}">{{ $stats['phone_display'] }}</a></b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Email</span><b><a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a></b></li>
                    <li style="grid-template-columns:160px 1fr"><span>SK pendirian</span><b>{{ config('sekolah.identitas.sk_pendirian') }}</b></li>
                    <li style="grid-template-columns:160px 1fr"><span>Luas tanah</span><b>{{ number_format(config('sekolah.identitas.luas_tanah_m2'), 0, ',', '.') }} m²</b></li>
                </ul>
            </div>
            <div class="surface-card env-card" style="background:var(--paper);--d: 120ms" data-reveal>
                <h3>Lingkungan belajar</h3>
                <p style="color:var(--muted);margin-top:14px">Smansa terletak di tengah kota, di kawasan perumahan yang berdampingan langsung dengan TK, SD, SMP, SMK, dan perguruan tinggi. Penataan sekolahnya modern, asri, dan penuh cita rasa seni, sehingga sekolah ini terus diminati dari tahun ke tahun.</p>
                <p style="color:var(--muted);margin-top:12px">Selain kelas reguler Kurikulum Merdeka, siswa bisa memilih {{ $stats['extracurricular_count'] }} ekstrakurikuler, dari basket dan Pramuka sampai KIR dan multimedia.</p>
                <ul class="env-facts">
                    <li><b>{{ number_format(config('sekolah.identitas.luas_tanah_m2'), 0, ',', '.') }} m²</b><span>Luas lahan sekolah</span></li>
                    <li><b>{{ $stats['extracurricular_count'] }}</b><span>Ekstrakurikuler aktif</span></li>
                    <li><b>Adiwiyata</b><span>Predikat nasional</span></li>
                    <li><b>Sejak {{ $stats['founded_year'] }}</b><span>Di Jl. Irian Jaya No. 1</span></li>
                </ul>
                <div class="env-actions">
                    <a href="{{ route('ekskul') }}" class="btn btn-ink">Lihat ekstrakurikuler</a>
                    <a href="{{ route('spmb') }}" class="btn btn-sun">Info SPMB</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="spmb">
    <div class="wrap">
        <div data-reveal>
            <h2>Siap jadi bagian dari cerita Smansa?</h2>
            <p>Cek jalur pendaftaran, kuota, dan simulasi rekomendasi jalur SPMB. Masih ragu? Tanyakan langsung ke panitia lewat WhatsApp.</p>
            <div class="spmb-actions">
                <a href="{{ route('spmb') }}" class="btn btn-ink">Buka panduan SPMB</a>
                <a href="{{ \App\Support\Sekolah::waUrl('spmb') }}" target="_blank" rel="noopener" class="btn btn-wa">Tanya via WhatsApp<span class="sr-only"> (membuka WhatsApp)</span></a>
            </div>
        </div>
        <div class="sources" data-reveal style="--d: 150ms">
            <h3>Sumber halaman ini</h3>
            <ul>
                <li><a href="{{ $bab2 }}" target="_blank" rel="noopener">Dokumen profil SMAN 1 Kota Mojokerto (BAB II)</a></li>
                <li><a href="https://sman1mojokerto.sch.id/visi-misi/" target="_blank" rel="noopener">Visi &amp; misi, situs resmi sekolah</a></li>
                <li><a href="{{ $wiki }}" target="_blank" rel="noopener">Wikipedia: SMA Negeri 1 Mojokerto</a></li>
                <li><a href="{{ $radarSnbp }}" target="_blank" rel="noopener">Radar Mojokerto, 27 April 2023</a></li>
                <li><a href="{{ $home }}" target="_blank" rel="noopener">Beranda situs resmi sekolah</a></li>
            </ul>
        </div>
    </div>
</section>
