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

            // Embed de YouTube / Vimeo (línea sola con URL)
            if (preg_match('#^(https?://(?:www\.)?(?:youtube\.com/watch\?v=|youtu\.be/|vimeo\.com/)[^\s]+)\s*$#', $line, $m)) {
                self::closeList($out, $inList);
                $embed = self::buildEmbed($m[1]);
                if ($embed) {
                    $out[] = $embed;
                    continue;
                }
            }

            // Imagen markdown: ![alt](url)
            if (preg_match('/^!\[([^\]]*)\]\(([^)]+)\)\s*$/', $line, $m)) {
                self::closeList($out, $inList);
                $alt = $m[1];
                $url = $m[2];
                $out[] = '<figure class="md-figure"><img src="' . $url . '" alt="' . $alt . '" loading="lazy">'
                       . ($alt ? '<figcaption>' . $alt . '</figcaption>' : '')
                       . '</figure>';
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

            // Checklist (interactivo: sin disabled)
            if (preg_match('/^[-*]\s\[([ xX])\]\s+(.*)/', $line, $m)) {
                if ($inList !== 'ul-check') {
                    self::closeList($out, $inList);
                    $out[] = '<ul class="md-check">';
                    $inList = 'ul-check';
                }
                $checked = ($m[1] === 'x' || $m[1] === 'X') ? ' checked' : '';
                $cls = $checked ? ' class="is-done"' : '';
                $out[] = '<li' . $cls . '><label><input type="checkbox"' . $checked . '><span>' . self::inline($m[2]) . '</span></label></li>';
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
        // Imagen inline ![alt](url)
        $s = preg_replace(
            '/!\[([^\]]*)\]\(([^)]+)\)/',
            '<img src="$2" alt="$1" loading="lazy" class="md-inline-img">',
            $s
        );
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

    /** Detecta YouTube / Vimeo y devuelve iframe responsive */
    private static function buildEmbed(string $url): ?string
    {
        // YouTube watch?v=, youtu.be/, embed/
        if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{6,})#', $url, $m)) {
            $id = $m[1];
            return '<div class="md-embed"><iframe src="https://www.youtube.com/embed/' . $id . '" '
                 . 'frameborder="0" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture" '
                 . 'allowfullscreen loading="lazy"></iframe></div>';
        }
        // Vimeo
        if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $m)) {
            $id = $m[1];
            return '<div class="md-embed"><iframe src="https://player.vimeo.com/video/' . $id . '" '
                 . 'frameborder="0" allow="autoplay; fullscreen" allowfullscreen loading="lazy"></iframe></div>';
        }
        return null;
    }
}
