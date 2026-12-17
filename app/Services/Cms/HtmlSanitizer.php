<?php

namespace App\Services\Cms;

class HtmlSanitizer
{
    /**
     * Allow the markup CMS editors need while stripping scripts and event handlers.
     */
    public function sanitize(?string $html): string
    {
        $html = $html ?? '';

        if (trim($html) === '') {
            return '';
        }

        // Fast path: strip executable bits without a full DOM rewrite when possible.
        $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html) ?? $html;
        $html = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $html) ?? $html;
        $html = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/iu', '', $html) ?? $html;
        $html = preg_replace('/\son[a-z]+\s*=\s*[^\s>]+/iu', '', $html) ?? $html;
        $html = preg_replace('/href\s*=\s*(["\'])\s*javascript:.*?\1/iu', 'href="#"', $html) ?? $html;

        $previous = libxml_use_internal_errors(true);
        $document = new \DOMDocument('1.0', 'UTF-8');
        $loaded = $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="cms-root">'.$html.'</div>',
            LIBXML_HTML_NODEFDTD
        );

        if (! $loaded) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            return $html;
        }

        $allowed = [
            'a' => ['href', 'class', 'title', 'target', 'rel'],
            'p' => ['class'],
            'h1' => ['class'],
            'h2' => ['class'],
            'h3' => ['class'],
            'h4' => ['class'],
            'span' => ['class', 'style'],
            'div' => ['class'],
            'br' => [],
            'strong' => ['class'],
            'b' => ['class'],
            'em' => ['class'],
            'i' => ['class'],
            'u' => ['class'],
            'ul' => ['class'],
            'ol' => ['class'],
            'li' => ['class'],
            'svg' => ['xmlns', 'width', 'height', 'viewbox', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'class', 'aria-hidden'],
            'path' => ['d', 'fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'class'],
            '#text' => [],
            '#cdata-section' => [],
            '#comment' => [],
        ];

        $root = $document->getElementById('cms-root');
        if (! $root) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);

            return $html;
        }

        $this->sanitizeChildren($root, $allowed);

        $output = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $output .= $document->saveHTML($child);
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $output !== '' ? $output : $html;
    }

    /**
     * @param  array<string, list<string>>  $allowed
     */
    private function sanitizeChildren(\DOMNode $parent, array $allowed): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof \DOMElement) {
                $tag = strtolower($node->tagName);

                if (! array_key_exists($tag, $allowed) || $tag === '#text') {
                    // Unwrap unknown elements, keep children.
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                    continue;
                }

                $allowedAttrs = $allowed[$tag];
                foreach (iterator_to_array($node->attributes ?? []) as $attr) {
                    $name = strtolower($attr->name);
                    if (str_starts_with($name, 'on') || ! in_array($name, $allowedAttrs, true)) {
                        $node->removeAttribute($attr->name);
                    }
                }

                if ($tag === 'a') {
                    $href = $node->getAttribute('href');
                    if ($href !== '' && preg_match('/^\s*javascript:/i', $href)) {
                        $node->removeAttribute('href');
                    }
                    if ($node->getAttribute('target') === '_blank' && $node->getAttribute('rel') === '') {
                        $node->setAttribute('rel', 'noopener noreferrer');
                    }
                }

                $this->sanitizeChildren($node, $allowed);
            } elseif ($node instanceof \DOMComment) {
                $parent->removeChild($node);
            }
        }
    }
}
