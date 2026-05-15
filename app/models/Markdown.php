<?php

/**
 * Convertidor minimalista de Markdown → HTML.
 * Soporta: headings, bold, italic, código inline, code blocks,
 * listas (bullet/numerada/checklist), citas, divisores, links.
 */
class Markdown
{
    public static function toHtml(string $text): string
    {
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        $lines = explode("\n", $text);
        $out   = [];
        $inCode = false;
        $inList = null; // 'ul' | 'ol' | null

        foreach ($lines as $line) {

            // Bloque de código
            if (preg_match('/^```/', $line)) {
                if ($inCode) {
                    $out[] = '</code></pre>';
                    $inCode = false;
                } else {
                    self::closeList($out, $inList);
                    $out[] = '<pre><code>';
                    $inCode = true;
                }
                continue;
            }
            if ($inCode) {
                $out[] = $line;
                continue;
            }

            // Divisor
            if (preg_match('/^---+\s*$/', $line)) {
                self::closeList($out, $inList);
                $out[] = '<hr>';
                continue;
            }

            // Headings
            if (preg_match('/^(#{1,3})\s+(.*)/', $line, $m)) {
                self::closeList($out, $inList);
                $lvl = strlen($m[1]);
                $out[] = "<h{$lvl}>" . self::inline($m[2]) . "</h{$lvl}>";
                continue;
            }

            // Cita
            if (preg_match('/^&gt;\s+(.*)/', $line, $m)) {
                self::closeList($out, $inList);
                $out[] = '<blockquote>' . self::inline($m[1]) . '</blockquote>';
                continue;
            }

            // Checklist
            if (preg_match('/^[-*]\s\[([ xX])\]\s+(.*)/', $line, $m)) {
                if ($inList !== 'ul-check') {
                    self::closeList($out, $inList);
                    $out[] = '<ul class="md-check">';
                    $inList = 'ul-check';
                }
                $checked = ($m[1] === 'x' || $m[1] === 'X') ? ' checked' : '';
                $out[] = '<li><input type="checkbox" disabled' . $checked . '> ' . self::inline($m[2]) . '</li>';
                continue;
            }

            // Lista numerada
            if (preg_match('/^\d+\.\s+(.*)/', $line, $m)) {
                if ($inList !== 'ol') {
                    self::closeList($out, $inList);
                    $out[] = '<ol>';
                    $inList = 'ol';
                }
                $out[] = '<li>' . self::inline($m[1]) . '</li>';
                continue;
            }

            // Lista bullet
            if (preg_match('/^[-*]\s+(.*)/', $line, $m)) {
                if ($inList !== 'ul') {
                    self::closeList($out, $inList);
                    $out[] = '<ul>';
                    $inList = 'ul';
                }
                $out[] = '<li>' . self::inline($m[1]) . '</li>';
                continue;
            }

            // Línea vacía
            if (trim($line) === '') {
                self::closeList($out, $inList);
                continue;
            }

            // Párrafo normal
            self::closeList($out, $inList);
            $out[] = '<p>' . self::inline($line) . '</p>';
        }

        self::closeList($out, $inList);
        if ($inCode) $out[] = '</code></pre>';

        return implode("\n", $out);
    }

    private static function closeList(array &$out, &$inList): void
    {
        if ($inList === 'ul' || $inList === 'ul-check') $out[] = '</ul>';
        elseif ($inList === 'ol') $out[] = '</ol>';
        $inList = null;
    }

    private static function inline(string $s): string
    {
        // Código inline
        $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s);
        // Bold
        $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s);
        // Italic
        $s = preg_replace('/_([^_]+)_/', '<em>$1</em>', $s);
        // Tachado
        $s = preg_replace('/~~([^~]+)~~/', '<del>$1</del>', $s);
        // Links [texto](url)
        $s = preg_replace(
            '/\[([^\]]+)\]\((https?:\/\/[^\)]+)\)/',
            '<a href="$2" target="_blank" rel="noopener">$1</a>',
            $s
        );
        return $s;
    }
}
