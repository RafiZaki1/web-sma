@include('errors.page', [
    'code' => 503,
    'heading' => 'Website sedang dalam perawatan',
    'message' => \App\Support\Sekolah::isPrototype()
        ? 'Halaman prototipe sedang dalam pemeliharaan. Untuk informasi resmi, silakan kunjungi situs sekolah di sman1mojokerto.sch.id.'
        : 'Kami sedang memperbarui website. Silakan kembali beberapa saat lagi. Untuk keperluan mendesak, hubungi WhatsApp layanan sekolah.',
])
