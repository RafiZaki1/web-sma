<?php

namespace App\Services\Moderation;

/** Menyamakan variasi penulisan sebelum dicocokkan dengan daftar kata terlarang. */
class TextNormalizer
{
    private const LEET = ['4' => 'a', '1' => 'i', '3' => 'e', '0' => 'o', '5' => 's', '@' => 'a', '$' => 's'];

    /** Huruf kecil, leetspeak dibaca sebagai huruf, huruf berulang lebih dari dua diringkas. */
    public function normalize(string $text): string
    {
        if (function_exists('normalizer_normalize')) {
            $text = normalizer_normalize($text, \Normalizer::FORM_KC) ?: $text;
        }
        $text = mb_strtolower($text);
        // Karakter tak terlihat yang bisa diselipkan di tengah kata.
        $text = preg_replace('/\p{Cf}+/u', '', $text) ?? '';

        // Leetspeak hanya pada potongan yang juga berisi huruf, supaya angka biasa tidak berubah.
        $text = preg_replace_callback(
            '/[\p{L}\p{N}@$]+/u',
            fn (array $m) => preg_match('/\p{L}/u', $m[0]) ? strtr($m[0], self::LEET) : $m[0],
            $text,
        ) ?? '';

        return preg_replace('/(\p{L})\1{2,}/u', '$1', $text) ?? '';
    }

    /**
     * Varian tanpa spasi dan tanda baca penyisip: "a n j i n g" dan "an.jing" menjadi "anjing".
     * Hanya huruf tunggal berurutan yang digabung; menghapus semua spasi akan membuat
     * kalimat biasa ("masuk sekolah") ikut cocok dengan kata terlarang.
     */
    public function compact(string $normalized): string
    {
        $words = [];
        $letters = '';

        foreach (preg_split('/\s+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $chunk) {
            $chunk = preg_replace('/[^\p{L}\p{N}]+/u', '', $chunk) ?? '';
            if (mb_strlen($chunk) === 1) {
                $letters .= $chunk;

                continue;
            }
            if ($letters !== '') {
                $words[] = $letters;
                $letters = '';
            }
            if ($chunk !== '') {
                $words[] = $chunk;
            }
        }
        if ($letters !== '') {
            $words[] = $letters;
        }

        return preg_replace('/(\p{L})\1{2,}/u', '$1', implode(' ', $words)) ?? '';
    }
}
