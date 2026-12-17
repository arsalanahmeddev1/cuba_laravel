<?php

namespace App\Services\Cms;

use App\Models\ServiceCategory;

class BeyondTheRoofContent
{
    /**
     * SectionHead markup from the homepage Beyond the Roof block.
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="max-w-3xl">
<p class="eyebrow text-accent">Beyond the roof</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">From the roof above you</span></span>
<span class="line-mask"><span style="--d: 110ms">to the spaces around you.</span></span>
</h2>
<p class="mt-6 max-w-2xl text-base leading-relaxed sm:text-lg text-muted-foreground">General contracting, remodeling, and exterior improvements bring the rest of your project together.</p>
</div>
HTML;
    }

    /**
     * "Also" links below the service grid (static frontend originals).
     *
     * @return list<array{id: string, title: string, url: string}>
     */
    public static function originalAlsoLinks(): array
    {
        return [
            [
                'id' => 'also-water-damage',
                'title' => 'Water damage & mold-related services',
                'url' => '/restoration',
            ],
            [
                'id' => 'also-insurance-claims',
                'title' => 'Insurance claims assistance',
                'url' => '/restoration',
            ],
            [
                'id' => 'also-snow-removal',
                'title' => 'Residential & commercial snow removal',
                'url' => '/snow-removal',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'content' => self::originalContentHtml(),
            'also_links' => self::originalAlsoLinks(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        $alsoLinks = $settings['also_links'] ?? null;
        if (! is_array($alsoLinks) || $alsoLinks === []) {
            $parsed = self::parseAlsoLinksFromFooter((string) ($settings['footer'] ?? ''));
            $settings['also_links'] = $parsed !== [] ? $parsed : $defaults['also_links'];
        }

        // Legacy CKEditor footer + old service-card attributes are no longer stored.
        unset($settings['footer'], $settings['attributes']);

        return $settings;
    }

    /**
     * Convert legacy footer HTML into also_links when possible.
     *
     * @return list<array{id: string, title: string, url: string}>
     */
    public static function parseAlsoLinksFromFooter(string $footer): array
    {
        if ($footer === '' || ! preg_match_all('/<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is', $footer, $matches, PREG_SET_ORDER)) {
            return [];
        }

        $links = [];
        foreach ($matches as $index => $match) {
            $url = html_entity_decode(trim($match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $title = trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($url === '' || $title === '') {
                continue;
            }

            $links[] = [
                'id' => 'also-migrated-'.($index + 1),
                'title' => $title,
                'url' => $url,
            ];
        }

        return $links;
    }

    /**
     * Homepage Beyond the Roof cards from featured service categories.
     *
     * @return list<array{id: string, title: string, image: string|null, image_alt: string, image_w: int, image_h: int, url: string}>
     */
    public static function featuredCategoryCards(?PageMediaService $media = null): array
    {
        $media ??= app(PageMediaService::class);

        return ServiceCategory::featuredOnHomepage()
            ->get()
            ->map(function (ServiceCategory $category) use ($media) {
                $settings = is_array($category->settings) ? $category->settings : [];
                $image = $media->normalizeUrl($settings['hero_image'] ?? null);

                return [
                    'id' => (string) $category->id,
                    'title' => (string) $category->name,
                    'image' => $image,
                    'image_alt' => (string) ($settings['hero_image_alt'] ?? $category->name),
                    'image_w' => (int) ($settings['hero_image_w'] ?? 1200),
                    'image_h' => (int) ($settings['hero_image_h'] ?? 800),
                    'url' => '/'.$category->slug,
                ];
            })
            ->values()
            ->all();
    }
}
