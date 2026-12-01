{{--
    Status formulir. Mode demo: formulir divalidasi lengkap dan menampilkan notifikasi sukses di browser,
    tetapi data tidak dikirim ke mana pun (lihat [data-demo-form] di resources/js/forms.js).
--}}
@if($readOnly ?? false)
    <p class="demo-note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/></svg>
        Mode demo: isian divalidasi seperti aslinya, tetapi tidak dikirim atau disimpan.
    </p>
@endif
@if($errors->any())
    <div class="form-alert is-error" role="alert" tabindex="-1" data-autofocus>
        <b>Formulir belum terkirim.</b>
        @if($errors->has('form'))
            {{ $errors->first('form') }}
        @else
            Periksa {{ $errors->count() }} isian yang ditandai di bawah.
        @endif
    </div>
@endif
