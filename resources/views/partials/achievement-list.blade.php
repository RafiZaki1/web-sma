{{-- Versi server-rendered papan prestasi; diganti komponen Vue saat JS aktif. --}}
<ul class="list achievement-list">
    @foreach($achievements as $item)
    <li data-category="{{ $item->level }}">
        <span class="ach-media">
            <img class="ach-photo{{ $item->image_url ? '' : ' is-placeholder' }}" src="{{ $item->image_url ?: '/images/logo-smansa.webp' }}" alt="{{ $item->image_url ? 'Dokumentasi '.$item->title : '' }}" loading="lazy" width="72" height="72">
            <span class="medal m{{ min($item->rank, 4) }}" aria-hidden="true">{{ $item->rank <= 3 ? $item->rank : '★' }}</span>
        </span>
        <div>
            <b>{{ $item->medal_label }} · {{ $item->title }}</b>
            <span>{{ collect([$item->student_name, $item->student_class, $item->category])->filter()->join(' • ') }}</span>
            <span class="ach-when"><time>{{ $item->when }}</time>@if($item->source_url) · <a href="{{ $item->source_url }}" target="_blank" rel="noopener">sumber</a>@endif</span>
        </div>
        @if($item->level)<span class="level {{ $item->level }}">{{ $item->level }}</span>@endif
    </li>
    @endforeach
</ul>
