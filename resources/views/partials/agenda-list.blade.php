{{--
    Kartu agenda kronologis, tanggal selalu memuat bulan & tahun.
    Parameter: $agendas, $withDescription (bool), $compact (bool: satu kolom untuk sidebar beranda)
--}}
@php($agendas = $agendas->sortBy('event_date')->values())
@if($agendas->isNotEmpty())
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json($agendas->map(fn ($a) => [
    '@context' => 'https://schema.org',
    '@type' => 'Event',
    'name' => $a->title,
    'startDate' => $a->event_date->toDateString(),
    'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    'description' => $a->description ?: $a->title,
    'location' => ['@type' => 'Place', 'name' => $a->location.', SMAN 1 Kota Mojokerto', 'address' => \App\Support\Sekolah::alamatLengkap()],
    'organizer' => ['@type' => 'EducationalOrganization', 'name' => 'SMAN 1 Kota Mojokerto', 'url' => \App\Support\Seo::url()],
])->values()->all()) !!}</script>
@endpush
@endif
@if($agendas->isEmpty())
    <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
        <p><b>Belum ada agenda dalam waktu dekat.</b> Kalender pendidikan lengkap bisa diunduh di Pusat Unduhan.</p>
    </div>
@else
<ul class="agenda-cards {{ !empty($compact) ? 'is-compact' : '' }}" role="list">
    @foreach($agendas as $agenda)
    <li class="agenda-card" data-cat="{{ \Illuminate\Support\Str::slug($agenda->category) }}">
        <time class="agenda-date" datetime="{{ $agenda->event_date->toDateString() }}">
            <small>{{ $agenda->event_date->translatedFormat('D') }}</small>
            <strong>{{ $agenda->event_date->format('d') }}</strong>
            <small>{{ $agenda->event_date->translatedFormat('M Y') }}</small>
        </time>
        <div class="agenda-body">
            <img class="agenda-photo{{ $agenda->image_url ? '' : ' is-placeholder' }}" src="{{ $agenda->image_url ?: '/images/logo-smansa.webp' }}" alt="{{ $agenda->image_url ? 'Foto '.$agenda->title : '' }}" loading="lazy" width="640" height="360">
            <div class="agenda-tags">
                <span class="level">{{ $agenda->category }}</span>
                @if($agenda->is_sample)@include('partials.sample-tag')@endif
            </div>
            <h3>{{ $agenda->title }}</h3>
            <p class="agenda-meta">
                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>{{ $agenda->time_range }}</span>
                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg>{{ $agenda->location }}</span>
            </p>
            @if(!empty($withDescription) && $agenda->description)
            <p class="agenda-desc">{{ $agenda->description }}</p>
            @endif
        </div>
    </li>
    @endforeach
</ul>
@endif
