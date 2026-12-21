{{-- Versi server-rendered papan prestasi; diganti komponen Vue saat JS aktif di beranda. --}}
<ul class="list achievement-list">
    @foreach($achievements as $item)
    @php
        $publicSourceUrl = ($item->source_url && ! str_contains((string) $item->source_url, 'sman1mojokerto.sch.id'))
            ? $item->source_url
            : null;
        $detailPayload = [
            'title' => $item->title,
            'medal_label' => $item->medal_label,
            'rank' => (int) $item->rank,
            'student_name' => $item->student_name,
            'student_class' => $item->student_class,
            'category' => $item->category,
            'level' => $item->level,
            'organizer' => $item->organizer,
            'when' => $item->when,
            'image_url' => $item->image_url ?: '/images/logo-smansa.webp',
            'has_photo' => (bool) $item->image_url,
            'summary' => $item->summary,
            'details' => $item->details,
            'source_url' => $publicSourceUrl,
        ];
    @endphp
    <li data-category="{{ $item->level }}" class="is-clickable" data-ach-detail='@json($detailPayload)'>
        <span class="ach-media">
            <img class="ach-photo{{ $item->image_url ? '' : ' is-placeholder' }}" src="{{ $item->image_url ?: '/images/logo-smansa.webp' }}" alt="{{ $item->image_url ? 'Dokumentasi '.$item->title : '' }}" loading="lazy" width="72" height="72">
            <span class="medal m{{ min($item->rank, 4) }}" aria-hidden="true">{{ $item->rank <= 3 ? $item->rank : '★' }}</span>
        </span>
        <div>
            <b class="ach-title-link">{{ $item->medal_label }} · {{ $item->title }}</b>
            <span>{{ collect([$item->student_name, $item->student_class, $item->category])->filter()->join(' • ') }}</span>
            @php($previewText = trim((string) ($item->summary ?: $item->details)))
            @if($previewText !== '')
                <p class="ach-summary">{{ \Illuminate\Support\Str::limit($previewText, 160) }}</p>
            @endif
            <span class="ach-when">
                <time>{{ $item->when }}</time>
                · <button type="button" class="ach-detail-btn" data-ach-detail='@json($detailPayload)'>Lihat detail</button>
                @if($publicSourceUrl)
                    · <a href="{{ $publicSourceUrl }}" target="_blank" rel="noopener">sumber &nearr;</a>
                @endif
            </span>
        </div>
        @if($item->level)<span class="level {{ $item->level }}">{{ $item->level }}</span>@endif
    </li>
    @endforeach
</ul>
