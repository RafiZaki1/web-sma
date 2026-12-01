<?php

/*
 * Membuat PDF contoh berlogo sekolah untuk setiap dokumen di DocumentSeeder::DOCS.
 * Hasil: public/dokumen/*.pdf. Jalankan dari root proyek:
 *
 *   php docs/tools/buat-pdf-contoh.php
 *
 * File yang sudah ada tidak ditimpa kecuali memakai --paksa.
 * PDF ditulis manual (tanpa library) supaya tidak menambah dependensi.
 */

require __DIR__.'/../../vendor/autoload.php';

use Database\Seeders\DocumentSeeder;

$root = dirname(__DIR__, 2);
$outDir = $root.'/public/dokumen';
$force = in_array('--paksa', $argv, true);
@mkdir($outDir, 0755, true);

// Logo PNG (transparan) -> JPEG berlatar putih untuk disisipkan ke PDF.
$png = imagecreatefrompng($root.'/public/images/logo-smansa.png');
$w = imagesx($png);
$h = imagesy($png);
$scale = 220 / $w;
$jw = (int) round($w * $scale);
$jh = (int) round($h * $scale);
$canvas = imagecreatetruecolor($jw, $jh);
imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
imagecopyresampled($canvas, $png, 0, 0, 0, 0, $jw, $jh, $w, $h);
ob_start();
imagejpeg($canvas, null, 88);
$logo = ob_get_clean();

/** Teks PDF (WinAnsi): escape karakter khusus, en dash -> \226. */
function pdf_text(string $s): string
{
    $s = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    $s = str_replace(['–', '—'], ['\\226', '\\227'], $s);

    return $s;
}

function pdf_wrap(string $text, int $max): array
{
    return explode("\n", wordwrap($text, $max, "\n", true));
}

$months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$made = 0;
$seen = [];
foreach (DocumentSeeder::DOCS as [$section, $title, $unit, $year, $file, $date]) {
    if (isset($seen[$file])) {
        continue;
    }
    $seen[$file] = true;
    $path = $outDir.'/'.$file;
    if (is_file($path) && ! $force) {
        continue;
    }

    $d = DateTime::createFromFormat('Y-m-d', $date);
    $dateLabel = $d->format('j').' '.$months[(int) $d->format('n')].' '.$d->format('Y');

    $ops = [];
    // Pita biru dan garis kuning (warna identitas sekolah).
    $ops[] = '0.114 0.275 0.569 rg 0 762 595 80 re f';
    $ops[] = '1 0.824 0.102 rg 0 756 595 6 re f';
    // Logo di atas kotak putih.
    $ops[] = '1 1 1 rg 40 772 74 62 re f';
    $ops[] = sprintf('q 66 0 0 %.2F 44 776 cm /Logo Do Q', 66 * $jh / $jw);
    $ops[] = 'BT 1 1 1 rg /F2 17 Tf 130 808 Td ('.pdf_text('SMA NEGERI 1 KOTA MOJOKERTO').') Tj ET';
    $ops[] = 'BT 1 1 1 rg /F1 10 Tf 130 790 Td ('.pdf_text('Jl. Irian Jaya No. 1, Kranggan, Kota Mojokerto, Jawa Timur 61321').') Tj ET';
    $ops[] = 'BT 1 1 1 rg /F1 10 Tf 130 776 Td ('.pdf_text('NPSN 20534748  |  Terakreditasi A  |  Sekolah Adiwiyata Nasional').') Tj ET';

    // Judul dokumen.
    $y = 700;
    foreach (pdf_wrap($title, 42) as $line) {
        $ops[] = 'BT 0.114 0.275 0.569 rg /F2 22 Tf 56 '.$y.' Td ('.pdf_text($line).') Tj ET';
        $y -= 28;
    }
    $y -= 6;
    foreach (['Unit penerbit: '.$unit, 'Tahun: '.$year, 'Tanggal terbit: '.$dateLabel] as $meta) {
        $ops[] = 'BT 0.24 0.29 0.4 rg /F1 11 Tf 56 '.$y.' Td ('.pdf_text($meta).') Tj ET';
        $y -= 17;
    }

    // Kotak keterangan dokumen contoh.
    $y -= 20;
    $boxTop = $y;
    $ops[] = '1 0.965 0.812 rg 56 '.($boxTop - 80).' 483 88 re f';
    $ops[] = '1 0.824 0.102 rg 56 '.($boxTop - 80).' 5 88 re f';
    $ops[] = 'BT 0.09 0.137 0.251 rg /F2 12 Tf 76 '.($boxTop - 16).' Td ('.pdf_text('DOKUMEN CONTOH').') Tj ET';
    $ty = $boxTop - 36;
    $note = 'Berkas ini adalah contoh untuk presentasi rancangan website SMAN 1 Kota Mojokerto. '
        .'Isi resmi akan diunggah oleh staf sekolah melalui panel admin, dan ukuran serta tanggal file di website diperbarui otomatis.';
    foreach (pdf_wrap($note, 84) as $line) {
        $ops[] = 'BT 0.09 0.137 0.251 rg /F1 10.5 Tf 76 '.$ty.' Td ('.pdf_text($line).') Tj ET';
        $ty -= 15;
    }

    // Garis isi tiruan agar terlihat seperti dokumen.
    $ly = $boxTop - 120;
    for ($i = 0; $i < 14; $i++) {
        $len = [483, 470, 483, 452, 483, 300][$i % 6];
        $ops[] = '0.85 0.88 0.94 rg 56 '.$ly.' '.$len.' 7 re f';
        $ly -= 22;
    }

    // Kaki halaman.
    $ops[] = '0.84 0.88 0.94 rg 56 60 483 1 re f';
    $ops[] = 'BT 0.3 0.35 0.46 rg /F1 9 Tf 56 44 Td ('.pdf_text('Rancangan website SMAN 1 Kota Mojokerto  |  Dokumen contoh, bukan dokumen resmi sekolah').') Tj ET';

    $content = implode("\n", $ops);

    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> /XObject << /Logo 6 0 R >> >> /Contents 7 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        "<< /Type /XObject /Subtype /Image /Width {$jw} /Height {$jh} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($logo)." >>\nstream\n".$logo."\nendstream",
        '<< /Length '.strlen($content)." >>\nstream\n".$content."\nendstream",
    ];
    $info = '<< /Title ('.pdf_text($title.' (contoh)').') /Author (SMAN 1 Kota Mojokerto) /Producer (Rancangan website SMAN 1 Kota Mojokerto) >>';
    $objects[] = $info;

    $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
    $offsets = [];
    foreach ($objects as $n => $obj) {
        $offsets[] = strlen($pdf);
        $pdf .= ($n + 1)." 0 obj\n".$obj."\nendobj\n";
    }
    $xref = strlen($pdf);
    $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
    foreach ($offsets as $o) {
        $pdf .= sprintf("%010d 00000 n \n", $o);
    }
    $pdf .= 'trailer << /Size '.(count($objects) + 1).' /Root 1 0 R /Info '.count($objects)." 0 R >>\nstartxref\n{$xref}\n%%EOF\n";

    file_put_contents($path, $pdf);
    $made++;
    echo "  {$file} (".round(strlen($pdf) / 1024)." KB)\n";
}

echo "{$made} PDF contoh dibuat di public/dokumen.\n";
