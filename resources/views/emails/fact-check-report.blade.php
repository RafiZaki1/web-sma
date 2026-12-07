<!DOCTYPE html>
<html lang="id">
<body style="margin:0;padding:24px;background:#F8FAFC;color:#09090B;font-family:Arial,sans-serif;font-size:14px;line-height:1.6">
    <div style="max-width:560px;margin:0 auto;padding:24px;background:#FFFFFF;border:1px solid #E4E4E7;border-radius:8px">
        <h1 style="margin:0 0 4px;font-size:18px">Laporan cek fakta baru</h1>
        <p style="margin:0 0 20px;color:#52525B">Menunggu verifikasi admin. Belum tampil di halaman publik.</p>

        <p style="margin:0;color:#52525B">Link yang dilaporkan (sengaja dibuat tidak bisa diklik)</p>
        <p style="margin:0 0 16px;font-family:Consolas,monospace;word-break:break-all">{{ $link !== '' ? $link : '(tanpa link)' }}</p>

        <p style="margin:0;color:#52525B">Kategori</p>
        <p style="margin:0 0 16px">{{ $category }}</p>

        <p style="margin:0;color:#52525B">Catatan pelapor</p>
        <p style="margin:0 0 16px;white-space:pre-wrap">{{ $note !== '' ? $note : '(tidak ada)' }}</p>

        @if($link !== '' || $factCheck->link_risk_note)
        <p style="margin:0;color:#52525B">Risiko link</p>
        <p style="margin:0 0 20px">{{ $factCheck->link_risk->value }} &middot; {{ $factCheck->link_risk->label() }}@if($factCheck->link_risk_note)<br>{{ $factCheck->link_risk_note }}@endif</p>
        @endif

        <p style="margin:0;color:#52525B">Tinjau di panel admin</p>
        <p style="margin:0;word-break:break-all"><a href="{{ $adminUrl }}">{{ $adminUrl }}</a></p>
    </div>
</body>
</html>
