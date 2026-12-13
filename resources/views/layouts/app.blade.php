@php
    $site = \App\Models\Setting::values();
    $isPrototype = \App\Support\Sekolah::isPrototype();
    $officialUrl = \App\Support\Sekolah::officialSiteUrl();
@endphp
<!DOCTYPE html>
<html lang="id">
@include('layouts.partials.head')
<body>

<a href="#main" class="skip">Langsung ke konten utama</a>

@include('layouts.partials.header')

<main id="main">
    @yield('content')
</main>

@include('layouts.partials.footer')
@include('layouts.partials.bottom-nav')

</body>
</html>
