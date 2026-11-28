<?php

namespace App\Support;

/**
 * News content is rendered unescaped, so keep only basic formatting tags
 * and drop event handlers, inline styles and script-like URLs.
 */
class HtmlSanitizer
{
    public static function clean(string $html): string
    {
        if (! str_contains($html, '<')) {
            $paragraphs = preg_split('/\R{2,}/', trim($html));

            return implode('', array_map(fn ($p) => '<p>'.nl2br(e($p)).'</p>', $paragraphs));
        }

        $html = preg_replace('#<(script|style|iframe)\b[^>]*>.*?</\1>#is', '', $html);
        $html = strip_tags($html, '<p><br><b><strong><i><em><u><a><ul><ol><li><h2><h3><blockquote><img><figure><figcaption>');
        $html = preg_replace('/\s+on\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+(style|class|id|srcset|sizes|data-[\w-]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        return preg_replace('/(href|src)\s*=\s*(["\']?)\s*(javascript|data|vbscript):[^"\'>\s]*\2/i', '$1="#"', $html);
    }
}
