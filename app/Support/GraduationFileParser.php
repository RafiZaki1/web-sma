<?php

namespace App\Support;

use DOMDocument;
use InvalidArgumentException;
use SimpleXMLElement;
use ZipArchive;

/**
 * Mengurai berkas data kelulusan siswa (Excel .xlsx, CSV/TSV/TXT, HTML .xls, dan PDF)
 * menjadi daftar baris seragam dengan atribut dinamis sesuai kolom yang ada pada file.
 */
class GraduationFileParser
{
    /**
     * @return array<int, array{nis: string, name: string, status: string, attributes: array<string, string>}>
     */
    public function parse(string $path, string $extension): array
    {
        $ext = strtolower(trim($extension));

        $rows = match ($ext) {
            'xlsx' => $this->parseXlsx($path),
            'csv', 'tsv', 'txt' => $this->parseDelimited($path),
            'xls' => $this->parseLegacyXls($path),
            'pdf' => $this->parsePdf($path),
            default => throw new InvalidArgumentException("Format berkas .{$ext} belum didukung. Gunakan Excel (.xlsx), CSV, atau PDF."),
        };

        return $this->normalizeRows($rows);
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseXlsx(string $path): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new InvalidArgumentException('Ekstensi ZIP PHP tidak aktif untuk membaca berkas .xlsx. Simpan sebagai .csv lalu unggah ulang.');
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new InvalidArgumentException('Berkas Excel (.xlsx) tidak dapat dibuka atau rusak.');
        }

        try {
            $sharedStrings = [];
            $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXml !== false) {
                $sst = @simplexml_load_string($sharedXml);
                if ($sst instanceof SimpleXMLElement) {
                    foreach ($sst->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } else {
                            $buf = '';
                            foreach ($si->r as $r) {
                                $buf .= (string) $r->t;
                            }
                            $sharedStrings[] = $buf;
                        }
                    }
                }
            }

            $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
            if ($sheetXml === false) {
                // Fallback: cari worksheet pertama yang ada di arsip.
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $name = $zip->getNameIndex($i);
                    if (is_string($name) && preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                        $sheetXml = $zip->getFromName($name);
                        break;
                    }
                }
            }

            if ($sheetXml === false) {
                throw new InvalidArgumentException('Worksheet tidak ditemukan di dalam berkas Excel (.xlsx).');
            }

            $sheet = @simplexml_load_string($sheetXml);
            if (! ($sheet instanceof SimpleXMLElement) || ! isset($sheet->sheetData)) {
                throw new InvalidArgumentException('Isi berkas Excel (.xlsx) tidak valid.');
            }

            $rows = [];
            foreach ($sheet->sheetData->row as $row) {
                $cells = [];
                $maxCol = -1;
                foreach ($row->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colIdx = $this->columnLettersToIndex($ref);
                    if ($colIdx < 0) {
                        $colIdx = $maxCol + 1;
                    }
                    $maxCol = max($maxCol, $colIdx);
                    $type = (string) $cell['t'];

                    if ($type === 's') {
                        $idx = (int) ((string) $cell->v);
                        $value = $sharedStrings[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        $value = (string) ($cell->is->t ?? '');
                        if ($value === '' && isset($cell->is->r)) {
                            foreach ($cell->is->r as $r) {
                                $value .= (string) $r->t;
                            }
                        }
                    } elseif ($type === 'b') {
                        $value = ((string) $cell->v) === '1' ? 'YA' : 'TIDAK';
                    } elseif ($type === 'str') {
                        $value = (string) ($cell->v ?? '');
                    } else {
                        $value = $this->formatExcelNumeric((string) ($cell->v ?? ''));
                    }

                    $cells[$colIdx] = $this->sanitizeCell($value);
                }

                if ($maxCol >= 0) {
                    $ordered = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $ordered[] = $cells[$c] ?? '';
                    }
                    if (implode('', $ordered) !== '') {
                        $rows[] = $ordered;
                    }
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseDelimited(string $path): array
    {
        $raw = @file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            throw new InvalidArgumentException('Berkas kosong atau tidak dapat dibaca.');
        }

        // Hapus UTF-8 BOM jika ada.
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        if ($lines === []) {
            return [];
        }

        // Deteksi pemisah kolom dari baris pertama yang terisi.
        $sample = $lines[0];
        $candidates = [';' => substr_count($sample, ';'), ',' => substr_count($sample, ','), "\t" => substr_count($sample, "\t"), '|' => substr_count($sample, '|')];
        arsort($candidates);
        $delimiter = array_key_first($candidates);
        if (($candidates[$delimiter] ?? 0) === 0) {
            $delimiter = ',';
        }

        $rows = [];
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $raw);
        rewind($handle);
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $cleaned = array_map(fn ($v) => trim((string) $v), $row);
            if (implode('', $cleaned) !== '') {
                $rows[] = $cleaned;
            }
        }
        fclose($handle);

        return $rows;
    }

    /**
     * Mendukung .xls berbasis tabel HTML atau SpreadsheetML XML (umum dari ekspor Dapodik/aplikasi sekolah).
     *
     * @return array<int, array<int, string>>
     */
    private function parseLegacyXls(string $path): array
    {
        $raw = @file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            throw new InvalidArgumentException('Berkas .xls tidak dapat dibaca.');
        }

        // Cek apakah ini Excel HTML table.
        if (stripos($raw, '<table') !== false || stripos($raw, '<tr') !== false) {
            $dom = new DOMDocument;
            @$dom->loadHTML('<?xml encoding="utf-8" ?>'.$raw);
            $rows = [];
            foreach ($dom->getElementsByTagName('tr') as $tr) {
                $cells = [];
                foreach ($tr->childNodes as $node) {
                    if (in_array(strtolower($node->nodeName), ['th', 'td'], true)) {
                        $cells[] = trim(preg_replace('/\s+/u', ' ', $node->textContent) ?? '');
                    }
                }
                if ($cells !== [] && implode('', $cells) !== '') {
                    $rows[] = $cells;
                }
            }
            if ($rows !== []) {
                return $rows;
            }
        }

        // Cek apakah ini SpreadsheetML XML.
        if (stripos($raw, '<Workbook') !== false && stripos($raw, '<Row') !== false) {
            $xml = @simplexml_load_string($raw);
            if ($xml instanceof SimpleXMLElement) {
                $rows = [];
                foreach ($xml->xpath('//*[local-name()="Row"]') ?: [] as $rowNode) {
                    $cells = [];
                    foreach ($rowNode->xpath('./*[local-name()="Cell"]/*[local-name()="Data"]') ?: [] as $dataNode) {
                        $cells[] = trim((string) $dataNode);
                    }
                    if ($cells !== [] && implode('', $cells) !== '') {
                        $rows[] = $cells;
                    }
                }
                if ($rows !== []) {
                    return $rows;
                }
            }
        }

        throw new InvalidArgumentException('Berkas .xls biner lama belum didukung langsung. Simpan ulang file di Excel sebagai format .xlsx atau .csv lalu unggah kembali.');
    }

    /**
     * Ekstraksi teks PDF murni PHP (stream FlateDecode + operator teks Tj/TJ).
     *
     * @return array<int, array<int, string>>
     */
    private function parsePdf(string $path): array
    {
        $binary = @file_get_contents($path);
        if ($binary === false || ! str_starts_with(ltrim($binary), '%PDF')) {
            throw new InvalidArgumentException('Berkas PDF tidak valid atau tidak dapat dibaca.');
        }

        $textChunks = [];
        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $binary, $matches)) {
            foreach ($matches[1] as $stream) {
                $decoded = @gzuncompress($stream);
                if ($decoded === false) {
                    $decoded = @gzinflate($stream);
                }
                if ($decoded === false) {
                    $decoded = $stream;
                }
                $extracted = $this->extractTextFromPdfStream($decoded);
                if ($extracted !== '') {
                    $textChunks[] = $extracted;
                }
            }
        }

        $fullText = trim(implode("\n", $textChunks));
        if ($fullText === '') {
            throw new InvalidArgumentException('Teks tabel tidak ditemukan di dalam PDF (kemungkinan PDF berupa hasil scan gambar). Gunakan PDF berbasis teks atau file Excel (.xlsx / .csv).');
        }

        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $fullText) ?: [])));
        $rows = [];

        foreach ($lines as $line) {
            if (str_contains($line, '|')) {
                $parts = array_map('trim', explode('|', $line));
            } elseif (str_contains($line, ';')) {
                $parts = array_map('trim', explode(';', $line));
            } elseif (str_contains($line, "\t")) {
                $parts = array_map('trim', explode("\t", $line));
            } elseif (preg_match('/\s{2,}/', $line)) {
                $parts = array_map('trim', preg_split('/\s{2,}/', $line) ?: []);
            } else {
                // Coba pola baris: [No?] <NIS 4-15 digit> <Nama ...> <Status>
                if (preg_match('/^(?:\d{1,4}\s+)?(\d{4,15})\s+(.+?)\s+(LULUS|TIDAK\s+LULUS|DITUNDA|BELUM\s+LULUS)$/i', $line, $m)) {
                    $parts = [$m[1], trim($m[2]), strtoupper(preg_replace('/\s+/', ' ', $m[3]) ?? $m[3])];
                    if ($rows === []) {
                        $rows[] = ['NIS', 'Nama', 'Status'];
                    }
                } else {
                    continue;
                }
            }

            $parts = array_values(array_filter($parts, fn ($v) => $v !== ''));
            if (count($parts) >= 2) {
                $rows[] = $parts;
            }
        }

        return $rows;
    }

    private function extractTextFromPdfStream(string $stream): string
    {
        if (! str_contains($stream, 'BT') || ! str_contains($stream, 'ET')) {
            return '';
        }

        $lines = [];
        if (preg_match_all('/BT(.*?)ET/s', $stream, $blocks)) {
            foreach ($blocks[1] as $block) {
                $currentLine = [];
                $lastY = null;
                $pattern = '/(?:\((?:\\\\.|[^\\\\()])*\)\s*Tj)|(?:\[.*?\]\s*TJ)|(?:T\*)|(?:(-?\d+(?:\.\d+)?)\s+(-?\d+(?:\.\d+)?)\s+T[dD])|(?:(?:-?\d+(?:\.\d+)?\s+){4}(-?\d+(?:\.\d+)?)\s+(-?\d+(?:\.\d+)?)\s+Tm)/s';

                if (preg_match_all($pattern, $block, $ops, PREG_SET_ORDER)) {
                    foreach ($ops as $op) {
                        $raw = trim($op[0]);
                        if ($raw === 'T*') {
                            if ($currentLine !== []) {
                                $lines[] = implode('  ', $currentLine);
                                $currentLine = [];
                            }
                            continue;
                        }
                        if (preg_match('/T[dD]$/', $raw)) {
                            $ty = (float) ($op[2] ?? 0);
                            if (abs($ty) > 0.5 && $currentLine !== []) {
                                $lines[] = implode('  ', $currentLine);
                                $currentLine = [];
                            }
                            continue;
                        }
                        if (str_ends_with($raw, 'Tm')) {
                            $y = (float) ($op[4] ?? 0);
                            if ($lastY !== null && abs($y - $lastY) > 2.0 && $currentLine !== []) {
                                $lines[] = implode('  ', $currentLine);
                                $currentLine = [];
                            }
                            $lastY = $y;
                            continue;
                        }

                        if (str_ends_with($raw, 'Tj')) {
                            if (preg_match('/^\((.*)\)\s*Tj$/s', $raw, $m)) {
                                $text = $this->sanitizeCell($this->unescapePdfString($m[1]));
                                if ($text !== '') {
                                    $currentLine[] = $text;
                                }
                            }
                        } elseif (str_ends_with($raw, 'TJ')) {
                            $buf = '';
                            if (preg_match_all('/\((?:\\\\.|[^\\\\()])*\)/s', $raw, $parts)) {
                                foreach ($parts[0] as $p) {
                                    $buf .= $this->unescapePdfString(substr($p, 1, -1));
                                }
                            }
                            $buf = $this->sanitizeCell($buf);
                            if ($buf !== '') {
                                $currentLine[] = $buf;
                            }
                        }
                    }
                }
                if ($currentLine !== []) {
                    $lines[] = implode('  ', $currentLine);
                }
            }
        }

        return implode("\n", $lines);
    }

    private function unescapePdfString(string $s): string
    {
        return str_replace(
            ['\\n', '\\r', '\\t', '\\(', '\\)', '\\\\'],
            ["\n", "\r", "\t", '(', ')', '\\'],
            $s
        );
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     * @return array<int, array{nis: string, name: string, status: string, attributes: array<string, string>}>
     */
    private function normalizeRows(array $rows): array
    {
        if (count($rows) < 2) {
            throw new InvalidArgumentException('Data siswa tidak ditemukan. Pastikan berkas memiliki baris judul kolom (misalnya Nama, NIS, Status) dan minimal 1 baris data siswa.');
        }

        // Cari baris header (yang memuat kolom nama dan/atau nis).
        $headerIndex = 0;
        $nisIdx = null;
        $nameIdx = null;
        $statusIdx = null;

        foreach (array_slice($rows, 0, 15, true) as $i => $candidate) {
            [$foundNis, $foundName, $foundStatus] = $this->detectKeyColumns($candidate);
            if ($foundNis !== null && $foundName !== null) {
                $headerIndex = $i;
                $nisIdx = $foundNis;
                $nameIdx = $foundName;
                $statusIdx = $foundStatus;
                break;
            }
        }

        if ($nisIdx === null || $nameIdx === null) {
            throw new InvalidArgumentException('Kolom "NIS" (atau NISN/No Induk) dan "Nama" tidak ditemukan pada baris judul berkas. Periksa kembali nama kolom di file Anda.');
        }

        $rawHeaders = $rows[$headerIndex];
        $headers = [];
        $seenLabels = [];
        foreach ($rawHeaders as $idx => $label) {
            $clean = $this->sanitizeCell($label);
            $base = $clean !== '' ? $clean : 'Kolom '.($idx + 1);
            $norm = mb_strtolower($base);
            if (isset($seenLabels[$norm])) {
                $seenLabels[$norm]++;
                $headers[$idx] = $base.' ('.$seenLabels[$norm].')';
            } else {
                $seenLabels[$norm] = 1;
                $headers[$idx] = $base;
            }
        }

        $records = [];
        for ($r = $headerIndex + 1; $r < count($rows); $r++) {
            $row = $rows[$r];
            $nis = trim((string) ($row[$nisIdx] ?? ''));
            $name = trim((string) ($row[$nameIdx] ?? ''));
            if ($nis === '' || $name === '') {
                continue;
            }

            $status = $statusIdx !== null ? trim((string) ($row[$statusIdx] ?? '')) : '';
            if ($status === '') {
                $status = 'LULUS';
            }

            $attributes = [];
            foreach ($headers as $cIdx => $colLabel) {
                $val = trim((string) ($row[$cIdx] ?? ''));
                if ($val === '') {
                    continue;
                }
                // Abaikan kolom nomor urut kosong/generik "No" bila nilainya cuma angka urutan
                $normHeader = mb_strtolower($colLabel);
                if (in_array($normHeader, ['no', 'no.', 'nomor'], true)) {
                    continue;
                }
                $attributes[$colLabel] = $val;
            }

            $records[] = [
                'nis' => $nis,
                'name' => $name,
                'status' => $status,
                'attributes' => $attributes,
            ];
        }

        if ($records === []) {
            throw new InvalidArgumentException('Tidak ada baris siswa valid yang berhasil dibaca dari berkas.');
        }

        return $records;
    }

    /**
     * @param  array<int, string>  $headers
     * @return array{0: ?int, 1: ?int, 2: ?int}
     */
    private function detectKeyColumns(array $headers): array
    {
        $nisIdx = null;
        $nameIdx = null;
        $statusIdx = null;

        foreach ($headers as $idx => $h) {
            $norm = mb_strtolower(trim(preg_replace('/[^a-z0-9\s]/iu', ' ', $h) ?? ''));
            $norm = preg_replace('/\s+/u', ' ', $norm) ?? '';

            if ($nisIdx === null && preg_match('/^(nis|nisn|no induk|nomor induk|no peserta|nomor peserta|id siswa)\b/', $norm)) {
                $nisIdx = $idx;
            } elseif ($nameIdx === null && preg_match('/^(nama|nama lengkap|nama siswa|peserta didik)\b/', $norm)) {
                $nameIdx = $idx;
            } elseif ($statusIdx === null && preg_match('/^(status|status kelulusan|kelulusan|keterangan|hasil|keputusan)\b/', $norm)) {
                $statusIdx = $idx;
            }
        }

        return [$nisIdx, $nameIdx, $statusIdx];
    }

    private function columnLettersToIndex(string $cellRef): int
    {
        if (! preg_match('/^([A-Z]+)/i', $cellRef, $m)) {
            return -1;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }

    private function formatExcelNumeric(string $raw): string
    {
        $val = trim($raw);
        if ($val === '') {
            return '';
        }
        // Hilangkan notasi ilmiah Excel untuk NIS/NISN panjang (misal 2.026001E+6) atau akhiran .0
        if (preg_match('/^-?\d+(?:\.\d+)?[eE][+\-]?\d+$/', $val)) {
            return sprintf('%.0f', (float) $val);
        }
        if (preg_match('/^-?\d+\.0+$/', $val)) {
            return preg_replace('/\.0+$/', '', $val) ?? $val;
        }

        return $val;
    }

    private function sanitizeCell(string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? $value;

        return trim($clean);
    }
}
