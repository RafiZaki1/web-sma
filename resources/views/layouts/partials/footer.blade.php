<footer class="site-footer">
    @php
        $services = \App\Models\Setting::services();
        $spmbYear = \App\Support\Sekolah::spmbConfig()['tahun'] ?? config('sekolah.spmb.tahun');
    @endphp
    <div class="wrap">
        <div class="foot foot-classic">
            <div class="foot-brand">
                <a href="{{ route('home') }}" class="foot-brand-head">
                    <img src="/images/logo-smansa-sm.webp" alt="Logo SMAN 1 Kota Mojokerto" width="54" height="47" loading="lazy">
                    <div>
                        <strong class="foot-brand-name">{{ $site['header_title'] }}</strong>
                        <span class="foot-brand-sub">{{ $site['header_subtitle'] }}</span>
                    </div>
                </a>
                <ul class="foot-info-list">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>{{ $site['address'] }}</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        <a href="tel:{{ config('sekolah.kontak.telepon_link') }}">Telepon TU: {{ $site['phone_display'] }}</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                        <a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">WhatsApp: {{ $site['whatsapp_display'] }}<span class="sr-only"> (membuka WhatsApp)</span></a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <span>{{ $site['office_hours'] }}</span>
                    </li>
                </ul>
                <div class="foot-badges" aria-label="Identitas resmi sekolah">
                    <span class="foot-badge foot-badge--gold">Terakreditasi {{ $site['accreditation'] }}</span>
                    <span class="foot-badge">NPSN {{ $site['npsn'] }}</span>
                </div>
                @include('partials.social-links')
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Sekolah</h2>
                <ul>
                    <li><a href="{{ route('profil') }}">Profil &amp; Sejarah</a></li>
                    <li><a href="{{ route('profil') }}#pimpinan">Sambutan Kepala Sekolah</a></li>
                    <li><a href="{{ route('profil') }}#struktur">Struktur Organisasi</a></li>
                    <li><a href="{{ route('sarpras') }}">Sarana Prasarana</a></li>
                    <li><a href="{{ route('guru') }}">Data Pendidik</a></li>
                    <li><a href="{{ route('ekskul') }}">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('prestasi') }}">Prestasi Siswa</a></li>
                </ul>
            </div>

            <div class="foot-col">
                <h2 class="foot-title">Informasi &amp; Layanan</h2>
                <ul>
                    <li><a href="{{ route('faq') }}">FAQ (Tanya Jawab)</a></li>
                    <li><a href="{{ route('kotak-pertanyaan') }}">Kotak Pertanyaan</a></li>
                    <li><a href="{{ route('spmb') }}">Informasi SPMB {{ $spmbYear }}</a></li>
                    @if($services['elearning'] || $services['cbt'])
                        <li><a href="{{ route('akademik') }}#layanan">{{ collect(['E-Learning' => $services['elearning'], 'CBT' => $services['cbt']])->filter()->keys()->join(' & ') }}</a></li>
                    @endif
                    <li><a href="{{ route('pengumuman') }}#kalender">Kalender Akademik</a></li>
                    @if(\App\Models\Setting::ppidEnabled())
                        <li><a href="{{ route('ppid') }}">PPID &amp; Informasi Publik</a></li>
                    @endif
                    <li><a href="{{ route('pengaduan') }}">Pengaduan &amp; Aspirasi</a></li>
                    <li><a href="{{ route('cek-fakta') }}">Cek Fakta &amp; Lapor Hoaks</a></li>
                    <li><a href="{{ route('alumni') }}">Layanan Alumni &amp; Tracer</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak &amp; Denah 2D</a></li>
                </ul>
            </div>

            <div class="foot-col foot-map-col">
                <div class="foot-map-head">
                    <h2 class="foot-title">Lokasi Sekolah</h2>
                    <a href="{{ route('kontak') }}#denah" class="foot-map-link">Denah 2D &rarr;</a>
                </div>
                <div class="map foot-map-classic">
                    <iframe title="Peta lokasi SMAN 1 Kota Mojokerto" src="https://www.google.com/maps?q={{ config('sekolah.alamat.lat') }},{{ config('sekolah.alamat.lng') }}&z=16&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>

        <div class="copy">
            <span>&copy; {{ date('Y') }} SMAN 1 Kota Mojokerto. Hak cipta dilindungi.</span>
        </div>
    </div>
</footer>
