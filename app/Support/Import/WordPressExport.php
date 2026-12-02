<?php

namespace App\Support\Import;

/** Reads a WordPress WXR export (Tools → Export) into plain arrays. Only text and metadata are read, never media. */
class WordPressExport
{
    /**
     * Media-library entries (attachments) with their file URL and the page they belong to.
     *
     * @return array{site:string,items:array<int,array{url:string,link:string,title:string,width:?int,height:?int}>}
     */
    public static function attachments(string $path): array
    {
        if (! is_file($path)) {
            throw new \InvalidArgumentException("Export file not found: {$path}");
        }
        $xml = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        if ($xml === false || ! isset($xml->channel)) {
            throw new \InvalidArgumentException('That does not look like a WordPress export (WXR) file.');
        }
        $site = (string) $xml->channel->children('http://wordpress.org/export/1.2/')->base_site_url;

        $items = [];
        foreach ($xml->channel->item as $item) {
            $wp = $item->children('http://wordpress.org/export/1.2/');
            if ((string) $wp->post_type !== 'attachment' || (string) $wp->attachment_url === '') {
                continue;
            }
            $dims = [null, null];
            foreach ($wp->postmeta as $m) {
                if ((string) $m->meta_key === '_wp_attachment_metadata') {
                    $meta = @unserialize((string) $m->meta_value, ['allowed_classes' => false]);
                    $dims = [is_array($meta) ? ($meta['width'] ?? null) : null, is_array($meta) ? ($meta['height'] ?? null) : null];
                }
            }
            $items[] = ['url' => (string) $wp->attachment_url, 'link' => (string) $item->link, 'title' => trim((string) $item->title), 'width' => $dims[0], 'height' => $dims[1]];
        }

        return ['site' => $site, 'items' => $items];
    }

    /**
     * @return array<int,array{type:string,status:string,slug:string,title:string,date:string,content:string,elementor:?string,meta:array<string,string>}>
     */
    public static function items(string $path): array
    {
        if (! is_file($path)) {
            throw new \InvalidArgumentException("Export file not found: {$path}");
        }
        $xml = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        if ($xml === false || ! isset($xml->channel)) {
            throw new \InvalidArgumentException('That does not look like a WordPress export (WXR) file.');
        }

        $items = [];
        foreach ($xml->channel->item as $item) {
            $wp = $item->children('http://wordpress.org/export/1.2/');
            $content = $item->children('http://purl.org/rss/1.0/modules/content/');
            $type = (string) $wp->post_type;
            if (in_array($type, ['attachment', 'nav_menu_item', 'revision', 'elementor_library', 'wp_global_styles'], true)) {
                continue;
            }
            $meta = [];
            foreach ($wp->postmeta as $m) {
                $meta[(string) $m->meta_key] = (string) $m->meta_value;
            }
            $items[] = [
                'type' => $type,
                'status' => (string) $wp->status,
                'slug' => (string) $wp->post_name,
                'title' => trim((string) $item->title),
                'date' => (string) $wp->post_date,
                'content' => (string) $content->encoded,
                'elementor' => $meta['_elementor_data'] ?? null,
                'meta' => $meta,
            ];
        }

        return $items;
    }
}
