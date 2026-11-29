{{-- Tombol layanan eksternal. URL kosong/placeholder = tombol nonaktif "Segera hadir". --}}
@if($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" class="btn {{ $class }}" style="margin-top:18px;width:100%">
        {{ $label }} <span aria-hidden="true">&nearr;</span><span class="sr-only">(membuka tab baru)</span>
    </a>
@else
    <button type="button" class="btn {{ $class }} btn-soon" style="margin-top:18px;width:100%" disabled aria-describedby="soon-{{ \Illuminate\Support\Str::slug($label) }}">
        Segera hadir
    </button>
    <small class="soon-note" id="soon-{{ \Illuminate\Support\Str::slug($label) }}">{{ $label }} belum dibuka. Hubungi TU untuk akses.</small>
@endif
