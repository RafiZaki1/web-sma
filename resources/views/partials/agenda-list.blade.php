{{-- Agenda dikelompokkan per bulan ("Desember 2026"), kronologis, tahun selalu tampil. --}}
@php($groups = $agendas->sortBy('event_date')->groupBy(fn ($a) => $a->event_date->format('Y-m')))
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
@if($groups->isEmpty())
    <p class="empty-note">Belum ada agenda terdekat. Kalender lengkap akan diumumkan oleh bagian Kurikulum.</p>
@else
<div class="agenda-groups">
    @foreach($groups as $month => $items)
    <div class="agenda-month">
        <h3 class="agenda-month-title">{{ $items->first()->event_date->translatedFormat('F Y') }}</h3>
        <ul class="list agenda">
            @foreach($items as $agenda)
            <li>
                <time class="day" datetime="{{ $agenda->event_date->toDateString() }}">
                    <strong>{{ $agenda->event_date->format('d') }}</strong>
                    <small>{{ $agenda->event_date->translatedFormat('M Y') }}</small>
                </time>
                <div>
                    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:2px">
                        <b>{{ $agenda->title }}</b>
                        <span class="level">{{ $agenda->category }}</span>
                    </div>
                    <span>{{ $agenda->event_date->translatedFormat('l') }} &bull; {{ $agenda->time_range }} &bull; {{ $agenda->location }}</span>
                    @if(!empty($withDescription) && $agenda->description)
                    <p style="font-size:13px;color:var(--muted);margin-top:4px">{{ $agenda->description }}</p>
                    @endif
                </div>
            </li>
            @endforeach
        </ul>
    </div>
    @endforeach
</div>
@endif
