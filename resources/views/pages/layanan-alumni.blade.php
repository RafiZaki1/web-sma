@extends('layouts.app')

@section('title', 'Layanan Alumni & Tracer Study — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Legalisir ijazah, surat keterangan, pengambilan ijazah, dan tracer study untuk alumni SMAN 1 Kota Mojokerto.')

@php
    use App\Models\AlumniService;
    use App\Support\Sekolah;

    $alumni = config('sekolah.alumni');
    $alumniHighlight = trim((string) ($stats['alumni_highlight'] ?? '')) ?: $alumni['highlight'];
    $dbServices = AlumniService::activeList();
    $alumniServices = $dbServices
        ? $dbServices->map(fn ($s) => [
            'judul' => $s->title,
            'persyaratan' => is_array($s->requirements) ? $s->requirements : [],
            'alur' => is_array($s->steps) ? $s->steps : [],
            'is_sample' => (bool) $s->is_sample,
        ])->all()
        : collect($alumni['layanan'])->map(fn ($s) => $s + ['is_sample' => ! empty($alumni['layanan_contoh'])])->all();
    $berkesan = collect($alumni['berkesan'])->filter(fn ($a) => Sekolah::filled($a['nama'] ?? '') && Sekolah::filled($a['kutipan'] ?? ''));
@endphp

@section('content')
<div class="page-hero">
    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a> &rsaquo; <span aria-current="page">Layanan Alumni</span>
        </nav>
        <h1>Layanan Alumni</h1>
        <p>Layanan administrasi untuk lulusan SMAN 1 Kota Mojokerto dan tracer study untuk memetakan perjalanan alumni setelah lulus.</p>
    </div>
</div>

<section>
    <div class="wrap">
        <p class="highlight-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 9 12 4 2 9l10 5 10-5Z"/><path d="M6 11v5c3 2 9 2 12 0v-5"/></svg>
            <span>{{ $alumniHighlight }} <a href="https://radarmojokerto.jawapos.com/berita-terbaru/826176583/sma-negeri-1-mojokerto-gercep-memberi-manfaat-pengambilan-ijazah-tanpa-syarat" target="_blank" rel="noopener">Baca beritanya &nearr;</a></span>
        </p>

        <div class="grid-3" style="margin-top:24px">
            @foreach($alumniServices as $svc)
            @php($req = collect($svc['persyaratan'])->filter(fn ($v) => Sekolah::filled($v)))
            @php($flow = collect($svc['alur'])->filter(fn ($v) => Sekolah::filled($v)))
            <div class="surface-card">
                <h2 style="font-size:20px">{{ $svc['judul'] }}</h2>
                @if(!empty($svc['is_sample']))@include('partials.sample-tag', ['label' => 'Contoh prosedur', 'title' => 'Prosedur umum, akan disesuaikan SOP resmi TU'])@endif
                @if($req->isNotEmpty())
                    <h3 class="mini-title">Persyaratan</h3>
                    <ul class="plain-list">@foreach($req as $r)<li>{{ $r }}</li>@endforeach</ul>
                @endif
                @if($flow->isNotEmpty())
                    <h3 class="mini-title">Alur</h3>
                    <ol class="plain-list">@foreach($flow as $f)<li>{{ $f }}</li>@endforeach</ol>
                @endif
            </div>
            @endforeach
        </div>
        <p style="margin-top:18px">Pertanyaan layanan alumni: <a href="{{ Sekolah::waUrl('alumni') }}" target="_blank" rel="noopener">WhatsApp {{ $stats['whatsapp_display'] }}<span class="sr-only"> (membuka WhatsApp)</span></a> &middot; <a href="tel:{{ config('sekolah.kontak.telepon_link') }}">Telepon TU {{ $stats['phone_display'] }}</a> ({{ $stats['office_hours'] }}).</p>
    </div>
</section>

@if($summary)
<section style="background:var(--sky)">
    <div class="wrap">
        <div class="head"><div>
            <h2>Hasil tracer study</h2>
            <p class="lead">Ringkasan dari {{ $summary['total'] }} responden alumni.</p>
        </div></div>
        <div class="grid-2">
            <div class="surface-card" style="background:var(--paper)">
                <h3>Status alumni saat ini</h3>
                <ul class="bar-list">
                    @foreach($summary['status'] as $label => $pct)
                    <li><span>{{ $label }}</span><span class="bar"><span style="width: {{ $pct }}%"></span></span><b>{{ $pct }}%</b></li>
                    @endforeach
                </ul>
            </div>
            <div class="surface-card" style="background:var(--paper)">
                <h3>Responden per angkatan</h3>
                <table class="schedule-table">
                    <thead><tr><th scope="col">Tahun lulus</th><th scope="col">Responden</th></tr></thead>
                    <tbody>@foreach($summary['per_year'] as $year => $n)<tr><td>{{ $year }}</td><td>{{ $n }}</td></tr>@endforeach</tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endif

@if($berkesan->isNotEmpty())
<section>
    <div class="wrap">
        <div class="head"><div><h2>Alumni berkesan</h2></div></div>
        <div class="grid-3">
            @foreach($berkesan as $a)
            <figure class="surface-card">
                <blockquote>“{{ $a['kutipan'] }}”</blockquote>
                <figcaption style="margin-top:12px"><b>{{ $a['nama'] }}</b>@if(Sekolah::filled($a['angkatan'] ?? '')), angkatan {{ $a['angkatan'] }}@endif @if(Sekolah::filled($a['kini'] ?? ''))<br><span class="muted-note">{{ $a['kini'] }}</span>@endif</figcaption>
            </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="tracer" @unless($summary) style="background:var(--sky)" @endunless>
    <div class="wrap" style="max-width:760px">
        <div class="head"><div>
            <h2>Tracer study alumni</h2>
            <p class="lead">Bantu sekolah mengetahui ke mana lulusan melangkah. Butuh sekitar 2 menit. Kolom bertanda * wajib diisi.</p>
        </div></div>

        <form method="post" action="{{ route('alumni.tracer') }}" class="surface-card public-form" style="background:var(--paper)" novalidate
              @if($readOnly) data-demo-form data-ref-prefix="TS" data-success-title="Tracer study terkirim" data-success-msg="Terima kasih sudah mengisi tracer study. Data Anda membantu sekolah memetakan perjalanan lulusan." @endif>
            @csrf
            @include('partials.form-status')
            @include('partials.form-honeypot')

            @include('partials.field', ['name' => 'name', 'label' => 'Nama lengkap *', 'autocomplete' => 'name', 'required' => true, 'max' => 120])
            <div class="form-row">
                @include('partials.field', ['name' => 'graduation_year', 'label' => 'Tahun lulus *', 'type' => 'number', 'required' => true, 'inputmode' => 'numeric', 'min' => 1983, 'maxValue' => now()->year])
                @include('partials.field', ['name' => 'status', 'label' => 'Status saat ini *', 'type' => 'select', 'required' => true, 'options' => array_combine(\App\Models\TracerResponse::STATUSES, \App\Models\TracerResponse::STATUSES)])
            </div>
            <div class="form-row">
                @include('partials.field', ['name' => 'institution', 'label' => 'Kampus / tempat kerja / usaha', 'autocomplete' => 'organization', 'max' => 150])
                @include('partials.field', ['name' => 'city', 'label' => 'Kota domisili', 'autocomplete' => 'address-level2', 'max' => 100])
            </div>
            <div class="form-group form-check">
                <input id="f-contactable" type="checkbox" name="contactable" value="1" @checked(old('contactable'))>
                <label for="f-contactable">Saya bersedia dihubungi sekolah (mis. untuk berbagi pengalaman dengan adik kelas)</label>
            </div>
            @include('partials.field', ['name' => 'contact', 'label' => 'Email atau WhatsApp', 'autocomplete' => 'email', 'max' => 150, 'requiredIf' => 'contactable', 'hint' => 'Wajib bila bersedia dihubungi.'])
            @include('partials.field', ['name' => 'testimonial', 'label' => 'Kesan untuk Smansa (opsional)', 'type' => 'textarea', 'max' => 1000, 'rows' => 3])

            <button type="submit" class="btn btn-ink">Kirim tracer study</button>
        </form>
    </div>
</section>
@endsection
