{{--
    Tombol layanan eksternal. Bila URL resmi belum diisi, tombol membuka tampilan demo ($demo = id <dialog>).
    Parameter: url, label, class, demo
--}}
@if($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" class="btn {{ $class }} btn-block">
        {{ $label }} <span aria-hidden="true">&nearr;</span><span class="sr-only">(membuka tab baru)</span>
    </a>
@else
    <button type="button" class="btn {{ $class }} btn-block" data-open-dialog="{{ $demo }}" aria-haspopup="dialog">
        Lihat demo {{ \Illuminate\Support\Str::after($label, ' ') }}
    </button>
    <small class="service-note">Tersambung ke sistem sekolah saat implementasi</small>
@endif
