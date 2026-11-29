<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'h2', 'h3', 'h4', 'ul', 'ol', 'li',
        'blockquote', 'pre', 'code', 'a', 'img', 'hr', 'span',
        'figure', 'figcaption',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title'],
    ];

    public static function clean(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return '';
        }

        // Khôi phục các thẻ định dạng hợp lệ nếu trước đó bị escape thành &lt;strong&gt;...
        $raw = preg_replace_callback(
            '/&lt;(\/?(?:strong|b|em|i|u|s|h[2-4]|ul|ol|li|blockquote|pre|code|br|p|figure|figcaption))&gt;/i',
            fn (array $m) => '<'.$m[1].'>',
            $raw
        ) ?? $raw;

        if (! preg_match('/<(p|figure)\b/i', $raw)) {
            $paragraphs = preg_split("/\r?\n\r?\n+/", $raw) ?: [$raw];
            $raw = collect($paragraphs)
                ->map(function (string $p): string {
                    $p = trim($p);
                    if ($p === '') {
                        return '';
                    }
                    if (preg_match('/^<(h[1-6]|ul|ol|blockquote|pre|div|hr|figure)\b/i', $p)) {
                        return $p;
                    }

                    return '<p>'.nl2br($p, false).'</p>';
                })
                ->filter()
                ->implode("\n");
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__root">'.$raw.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('__root');
        if (! $root) {
            return e($raw);
        }

        self::sanitizeNode($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    /**
     * Gắn id neo vào các thẻ h2/h3 và trích xuất danh sách mục lục.
     *
     * @return array{html: string, toc: array<int, array{id: string, text: string, level: int}>}
     */
    public static function withTableOfContents(string $html): array
    {
        $toc = [];
        if (trim($html) === '') {
            return ['html' => '', 'toc' => []];
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="__root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('__root');
        if (! $root) {
            return ['html' => $html, 'toc' => []];
        }

        $index = 0;
        $xpath = new DOMXPath($dom);
        foreach ($xpath->query('.//h2 | .//h3', $root) as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }
            $text = trim($node->textContent);
            if ($text === '') {
                continue;
            }
            $cleanText = trim((string) preg_replace('/^\s*\d+[\.\)\-:]\s*/u', '', $text)) ?: $text;
            $index++;
            $id = 'muc-'.$index;
            $node->setAttribute('id', $id);
            $existing = $node->getAttribute('class');
            $node->setAttribute('class', trim($existing.' scroll-mt-24'));
            $toc[] = [
                'id' => $id,
                'text' => $cleanText,
                'level' => $node->tagName === 'h2' ? 2 : 3,
            ];
        }

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return ['html' => trim($out), 'toc' => $toc];
    }

    private static function sanitizeNode(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if ($node->nodeType === XML_ELEMENT_NODE && $node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'svg'], true)) {
                    $parent->removeChild($node);
                    continue;
                }

                if ($tag === 'h1') {
                    $tag = 'h2';
                }

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    self::sanitizeNode($node);
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                    continue;
                }

                $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
                $toRemove = [];
                foreach ($node->attributes as $attr) {
                    $name = strtolower($attr->name);
                    if (! in_array($name, $allowed, true)) {
                        $toRemove[] = $attr->name;
                        continue;
                    }
                    if (in_array($name, ['href', 'src'], true)) {
                        $val = trim($attr->value);
                        if (! preg_match('#^(https?://|/|mailto:)#i', $val)) {
                            $toRemove[] = $attr->name;
                        }
                    }
                }
                foreach ($toRemove as $attrName) {
                    $node->removeAttribute($attrName);
                }

                if ($tag === 'a' && $node->hasAttribute('href')) {
                    $node->setAttribute('rel', 'noopener noreferrer');
                }

                self::sanitizeNode($node);
            } elseif ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);
            }
        }
    }
}
