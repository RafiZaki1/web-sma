{{-- Kartu identitas staf. Parameter: $people (Teacher[]), $band (teks pita bawah kartu) --}}
@php
    $subjectOf = fn ($role) => trim(preg_split('/\s+(dan|&)\s+/i', trim(preg_replace('/^Guru\s+/i', '', $role)))[0]);
    $zoomEnabled = \App\Models\Setting::guruZoomEnabled();
@endphp
<p class="guru-count" aria-live="polite">Menampilkan <b data-count-shown>{{ $people->count() }}</b> dari {{ $people->count() }} orang</p>
<ul class="guru-grid" role="list">
    @foreach($people as $t)
        @php
            $roleLabel = $t->staff_type === 'tendik' || $t->role === 'Kepala Sekolah' ? 'JABATAN' : 'MATA PELAJARAN';
            $roleValue = preg_replace('/^Guru\s+/i', '', $t->role);
            $idLabel = $t->nip ? 'NIP' : 'STATUS';
            $idValue = $t->nip ?: $band;
        @endphp
        <li class="guru-item" data-search="{{ \Illuminate\Support\Str::lower($t->name.' '.$t->role) }}" data-subject="{{ \Illuminate\Support\Str::lower($subjectOf($t->role)) }}" @if($loop->index >= 20) hidden @endif>
            <article class="idcard" aria-label="{{ $t->name }}, {{ $t->role }}{{ $t->is_sample ? ' (data contoh)' : '' }}">
                <span class="idcard-inner">
                    <span class="idcard-face idcard-front">
                        @if($zoomEnabled)
                            <button
                                type="button"
                                class="idcard-zoom-btn"
                                data-staff-zoom
                                data-name="{{ $t->name }}"
                                data-photo="{{ $t->photo_url ?: '' }}"
                                data-initials="{{ $t->initials }}"
                                data-role-label="{{ $roleLabel }}"
                                data-role="{{ $roleValue }}"
                                data-id-label="{{ $idLabel }}"
                                data-id-value="{{ $idValue }}"
                                data-band="{{ $band }}"
                                title="Perbesar kartu"
                                aria-label="Perbesar kartu {{ $t->name }}"
                            >
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
                            </button>
                        @endif
                        <span class="idcard-school">SMAN 1 KOTA MOJOKERTO</span>
                        <span class="idcard-body">
                            <span class="idcard-photo">
                                @if($t->photo_url)
                                    <img src="{{ $t->photo_url }}" alt="Foto {{ $t->name }}" loading="lazy" decoding="async" width="480" height="720">
                                @else
                                    <span class="idcard-initials" aria-hidden="true">{{ $t->initials }}</span>
                                @endif
                            </span>
                            <span class="idcard-info">
                                <span class="idcard-big">{{ \Illuminate\Support\Str::upper($t->card_name) }}</span>
                                <span class="idcard-field"><small>NAMA</small>{{ $t->name }}</span>
                                <span class="idcard-row">
                                    <span class="idcard-field"><small>{{ $roleLabel }}</small>{{ $roleValue }}</span>
                                </span>
                                <span class="idcard-row">
                                    <span class="idcard-field"><small>{{ $idLabel }}</small>{{ $idValue }}</span>
                                </span>
                            </span>
                        </span>
                        @if($t->is_sample)@include('partials.sample-tag', ['class' => 'idcard-sample'])@endif
                        <img class="idcard-seal" src="{{ $logo }}" alt="" loading="lazy" decoding="async" width="54" height="47">
                        <span class="idcard-band">{{ $band }}</span>
                    </span>
                </span>
            </article>
        </li>
    @endforeach
</ul>
<nav class="news-pagination" data-staff-pagination aria-label="Halaman {{ strtolower($band) }}" @if($people->count() <= 20) hidden @endif>
    <div class="news-pagination-btns" data-staff-pagination-btns></div>
</nav>
<div class="empty-state guru-empty" hidden>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
    <p><b>Tidak ada yang cocok dengan pencarian.</b> Coba kata kunci lain atau <button type="button" class="link-btn" data-reset>tampilkan semua</button>.</p>
</div>
