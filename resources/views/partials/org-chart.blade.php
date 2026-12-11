{{-- Bagan organisasi berbasis CSS (bukan gambar). Nama yang belum diisi tidak ditampilkan; kotak cukup memuat jabatan. --}}
@php
    $s = \App\Models\OrgMember::groupedForChart() ?? config('sekolah.struktur');
    $box = function (array $p, string $variant = '') {
        $filled = \App\Support\Sekolah::filled($p['nama'] ?? '');
        return '<div class="org-box '.$variant.'"><span class="org-role">'.e($p['jabatan']).'</span>'
            .($filled ? '<span class="org-name">'.e($p['nama']).'</span>' : '').'</div>';
    };
@endphp
<div class="org-chart" role="group" aria-label="Bagan struktur organisasi SMAN 1 Kota Mojokerto">
    <div class="org-level org-top">{!! $box($s['pimpinan'], 'is-lead') !!}</div>
    <div class="org-level org-side" aria-label="Unsur pendukung">
        @foreach($s['mitra'] as $p){!! $box($p, 'is-side') !!}@endforeach
    </div>
    <div class="org-level org-row">
        @foreach($s['wakil'] as $p){!! $box($p) !!}@endforeach
    </div>
    <div class="org-level org-row">
        @foreach($s['koordinator'] as $p){!! $box($p, 'is-sub') !!}@endforeach
    </div>
</div>
