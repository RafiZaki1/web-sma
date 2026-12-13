@extends('layouts.app')

@section('title', 'Kotak Pertanyaan — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Ajukan pertanyaan atau berikan masukan dan saran kepada Service Desk SMA Negeri 1 Kota Mojokerto.')

@section('content')
@php
    $activeType = old('type', request('jenis') === 'masukan' ? 'masukan' : 'pertanyaan');
    $sent = session('qbox_sent');
@endphp

<section class="qbox-section" data-qbox-root>
    <div class="wrap">
        <div class="qbox-header" data-reveal>
            <span class="faq-kicker">Layanan Informasi &amp; Service Desk</span>
            <h1>Kotak Pertanyaan &amp; Masukan</h1>
            <p>Kami siap membantu menjawab pertanyaan seputar pendaftaran SPMB, akademik, fasilitas, maupun menerima saran membangun untuk SMAN 1 Kota Mojokerto.</p>
        </div>

        @if($sent)
            <div class="qbox-alert" role="status">
                <span class="qbox-alert-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <div>
                    <strong>{{ $sent['type'] === 'masukan' ? 'Masukan & saran Anda berhasil dikirim!' : 'Pertanyaan Anda berhasil dikirim!' }}</strong>
                    <p>Nomor tiket Anda: <code>{{ $sent['ticket'] }}</code>. Tim layanan SMAN 1 Kota Mojokerto akan menindaklanjuti pesan Anda melalui WhatsApp atau email yang dicantumkan.@if(!empty($sent['demo'])) <em>(Mode pratinjau/demo)</em>@endif</p>
                </div>
            </div>
        @endif

        <!-- Tab Switcher: Ajukan Pertanyaan | Beri Masukan & Saran -->
        <div class="qbox-tabs-wrap">
            <div class="qbox-tabs" role="tablist" aria-label="Pilih jenis pesan">
                <button type="button" class="qbox-tab{{ $activeType !== 'masukan' ? ' is-active' : '' }}" data-qbox-tab="pertanyaan" role="tab" aria-selected="{{ $activeType !== 'masukan' ? 'true' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span>Ajukan Pertanyaan</span>
                </button>
                <button type="button" class="qbox-tab{{ $activeType === 'masukan' ? ' is-active' : '' }}" data-qbox-tab="masukan" role="tab" aria-selected="{{ $activeType === 'masukan' ? 'true' : 'false' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    <span>Beri Masukan &amp; Saran</span>
                </button>
            </div>
        </div>

        <!-- 2-Column Split Card -->
        <div class="qbox-card" data-reveal>
            <!-- Left Panel: Informasi Kontak -->
            <aside class="qbox-info">
                <h2>Informasi Kontak</h2>
                <p class="qbox-info-sub">Kami selalu terbuka untuk mendengarkan masukan dan menjawab pertanyaan Anda. Gunakan formulir di samping atau hubungi kontak resmi berikut.</p>

                <ul class="qbox-contact-list">
                    <li>
                        <span class="qbox-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                        </span>
                        <div>
                            <strong>Telepon</strong>
                            <a href="tel:{{ config('sekolah.kontak.telepon_link') }}">{{ $stats['phone_display'] }}</a>
                        </div>
                    </li>
                    <li>
                        <span class="qbox-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>
                        </span>
                        <div>
                            <strong>WhatsApp Resmi</strong>
                            <a href="{{ \App\Support\Sekolah::waUrl() }}" target="_blank" rel="noopener">{{ $stats['whatsapp_display'] }}</a>
                        </div>
                    </li>
                    <li>
                        <span class="qbox-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        </span>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:{{ $stats['email'] }}">{{ $stats['email'] }}</a>
                        </div>
                    </li>
                    <li>
                        <span class="qbox-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                        <div>
                            <strong>Lokasi</strong>
                            <span>{{ $stats['address'] }}</span>
                        </div>
                    </li>
                </ul>

                <div class="qbox-info-foot">
                    <span>Jam layanan TU: {{ $stats['office_hours'] }}</span>
                    <a href="{{ route('faq') }}">&larr; Lihat halaman FAQ</a>
                </div>
            </aside>

            <!-- Right Panel: Formulir -->
            <form method="POST" action="{{ route('kotak-pertanyaan.store') }}" class="qbox-form">
                @csrf
                <input type="hidden" name="type" value="{{ $activeType }}" data-qbox-type-input>

                <div class="qbox-row-2">
                    <div class="qbox-field">
                        <label for="qb_name">Nama Lengkap <span class="req">*</span></label>
                        <input id="qb_name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Masukkan nama lengkap">
                        @error('name')<span class="qbox-err">{{ $message }}</span>@enderror
                    </div>

                    <div class="qbox-field">
                        <label for="qb_wa">Nomor WhatsApp <span class="req">*</span></label>
                        <input id="qb_wa" type="tel" name="whatsapp" value="{{ old('whatsapp') }}" required maxlength="30" placeholder="081234567890">
                        @error('whatsapp')<span class="qbox-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="qbox-field">
                    <label for="qb_email">Email <span class="req">*</span></label>
                    <input id="qb_email" type="email" name="email" value="{{ old('email') }}" required maxlength="160" placeholder="email@contoh.com">
                    @error('email')<span class="qbox-err">{{ $message }}</span>@enderror
                </div>

                <div class="qbox-field">
                    <label for="qb_category" data-qbox-cat-label>{{ $activeType === 'masukan' ? 'Kategori Masukan' : 'Kategori Pertanyaan' }} <span class="req">*</span></label>
                    <select id="qb_category" name="category" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')<span class="qbox-err">{{ $message }}</span>@enderror
                </div>

                <div class="qbox-field">
                    <label for="qb_message" data-qbox-msg-label>{{ $activeType === 'masukan' ? 'Masukan & Saran Anda' : 'Pesan Anda' }} <span class="req">*</span></label>
                    <textarea id="qb_message" name="message" rows="5" required minlength="10" maxlength="3000" data-qbox-textarea placeholder="Tuliskan detail pertanyaan atau kebutuhan informasi Anda di sini...">{{ old('message') }}</textarea>
                    <div class="qbox-counter"><span data-qbox-count>{{ mb_strlen((string) old('message', '')) }}</span>/3000 karakter</div>
                    @error('message')<span class="qbox-err">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="qbox-submit" data-qbox-submit>
                    <span data-qbox-submit-text>{{ $activeType === 'masukan' ? 'Kirim Masukan' : 'Kirim Pesan' }}</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                </button>
            </form>
        </div>
    </div>
</section>

<script>
(() => {
    const root = document.querySelector('[data-qbox-root]');
    if (!root) return;

    const tabs = [...root.querySelectorAll('[data-qbox-tab]')];
    const typeInput = root.querySelector('[data-qbox-type-input]');
    const catLabel = root.querySelector('[data-qbox-cat-label]');
    const msgLabel = root.querySelector('[data-qbox-msg-label]');
    const textarea = root.querySelector('[data-qbox-textarea]');
    const counter = root.querySelector('[data-qbox-count]');
    const submitText = root.querySelector('[data-qbox-submit-text]');

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const isMasukan = tab.dataset.qboxTab === 'masukan';
            tabs.forEach((t) => {
                const active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', String(active));
            });
            if (typeInput) typeInput.value = isMasukan ? 'masukan' : 'pertanyaan';
            if (catLabel) catLabel.innerHTML = `${isMasukan ? 'Kategori Masukan' : 'Kategori Pertanyaan'} <span class="req">*</span>`;
            if (msgLabel) msgLabel.innerHTML = `${isMasukan ? 'Masukan & Saran Anda' : 'Pesan Anda'} <span class="req">*</span>`;
            if (textarea) {
                textarea.placeholder = isMasukan
                    ? 'Tuliskan masukan, kritik membangun, atau saran Anda untuk SMAN 1 Kota Mojokerto...'
                    : 'Tuliskan detail pertanyaan atau kebutuhan informasi Anda di sini...';
            }
            if (submitText) submitText.textContent = isMasukan ? 'Kirim Masukan' : 'Kirim Pesan';
        });
    });

    if (textarea && counter) {
        const syncCount = () => { counter.textContent = String(textarea.value.length); };
        textarea.addEventListener('input', syncCount);
        syncCount();
    }
})();
</script>
@endsection
