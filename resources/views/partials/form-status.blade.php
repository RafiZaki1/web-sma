@if($readOnly ?? false)
    @if(\App\Support\Sekolah::isPrototype())
        <p class="form-alert" role="status">Mode prototipe: formulir ini hanya pratinjau tata letak dan tidak aktif menerima kiriman data. Untuk layanan resmi, kunjungi <a href="{{ \App\Support\Sekolah::officialSiteUrl() }}" target="_blank" rel="noopener">sman1mojokerto.sch.id &nearr;</a>.</p>
    @else
        <p class="form-alert" role="status">Formulir online sedang tidak aktif. Silakan hubungi sekolah lewat <a href="https://wa.me/{{ $stats['whatsapp_number'] }}" target="_blank" rel="noopener">WhatsApp {{ $stats['whatsapp_display'] }}</a> atau datang ke kantor TU.</p>
    @endif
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
