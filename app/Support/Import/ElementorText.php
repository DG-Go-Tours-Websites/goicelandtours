<?php

namespace App\Support\Import;

use App\Support\Html;

/**
 * Turns Elementor page data (the `_elementor_data` post meta of a WordPress export) into plain, ordered content blocks.
 * Layout, styling and images are deliberately ignored: only the owner's TEXT is carried over.
 */
class ElementorText
{
    /**
     * @return array<int,array{type:string,html:string,text:string}>
     */
    public static function blocks(?string $json): array
    {
        $data = json_decode((string) $json, true);
        if (! is_array($data)) {
            return [];
        }
        $blocks = [];
        self::walk($data, $blocks);

        return $blocks;
    }

    /** All blocks as one sanitised HTML string (headings, paragraphs, lists). */
    public static function html(array $blocks): string
    {
        return Html::clean(implode("\n", array_column($blocks, 'html')));
    }

    private static function walk(array $elements, array &$out): void
    {
        foreach ($elements as $el) {
            if (! is_array($el)) {
                continue;
            }
            if (($el['elType'] ?? '') === 'widget') {
                self::widget($el['widgetType'] ?? '', $el['settings'] ?? [], $out);
            }
            if (! empty($el['elements'])) {
                self::walk($el['elements'], $out);
            }
        }
    }

    private static function add(array &$out, string $type, string $html): void
    {
        $text = trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5));
        if ($text !== '') {
            $out[] = ['type' => $type, 'html' => $html, 'text' => preg_replace('/\s+/', ' ', $text)];
        }
    }

    private static function widget(string $type, array $s, array &$out): void
    {
        switch ($type) {
            case 'heading':
                $size = $s['header_size'] ?? 'h2'; // Elementor omits the key for the default level
                $tag = in_array($size, ['h1', 'h2', 'h3', 'h4'], true) ? $size : 'h2';
                self::add($out, 'heading', "<{$tag}>".strip_tags((string) ($s['title'] ?? ''), '<br><strong><em>')."</{$tag}>");
                break;
            case 'text-editor':
                self::add($out, 'text', (string) ($s['editor'] ?? ''));
                break;
            case 'icon-list':
                $items = array_map(fn ($i) => '<li>'.e(strip_tags((string) ($i['text'] ?? ''))).'</li>', $s['icon_list'] ?? []);
                self::add($out, 'list', $items ? '<ul>'.implode('', $items).'</ul>' : '');
                break;
            case 'accordion':
            case 'toggle':
                foreach ($s['tabs'] ?? [] as $tab) {
                    $q = strip_tags((string) ($tab['tab_title'] ?? ''));
                    $a = (string) ($tab['tab_content'] ?? '');
                    if ($q !== '') {
                        $out[] = ['type' => 'faq', 'html' => '<h3>'.e($q).'</h3>'.$a, 'text' => $q, 'question' => $q, 'answer' => trim(preg_replace('/\s+/', ' ', strip_tags($a)))];
                    }
                }
                break;
            case 'button':
                if (! empty($s['text'])) {
                    $out[] = ['type' => 'button', 'html' => '', 'text' => strip_tags((string) $s['text'])];
                }
                break;
        }
    }
}
