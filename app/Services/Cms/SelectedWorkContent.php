<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class SelectedWorkContent
{
    /**
     * Section head + gallery CTA from the homepage Selected Work block.
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
<div class="max-w-3xl">
<p class="eyebrow text-accent">Selected work</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">A Selection of</span></span>
<span class="line-mask"><span style="--d: 110ms">San Souci Projects</span></span>
</h2>
<p class="mt-6 max-w-2xl text-base leading-relaxed sm:text-lg text-muted-foreground">Explore our roofing, general contracting, remodeling, and exterior projects.</p>
</div>
<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 border border-current hover:bg-foreground hover:text-background" href="/our-work">View the full gallery<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
</div>
HTML;
    }

    /**
     * Closing brand note below the photo grid.
     */
    public static function originalFooterHtml(): string
    {
        return <<<'HTML'
<div class="mt-12 border-t border-border pt-8">
<p class="eyebrow text-accent">San Souci — a name inspired by peace of mind</p>
<h2 class="mt-6 text-5xl leading-none text-foreground sm:text-7xl md:text-8xl">
<span class="line-mask"><span style="--d: 0ms">WITHOUT CARE</span></span>
</h2>
<p class="mt-4 max-w-2xl leading-relaxed text-muted-foreground">The French expression “sans souci” means “without worry.” For us, that idea starts with listening, explaining the work clearly, and respecting your home.</p>
</div>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalGallery(): array
    {
        return [
            [
                'id' => 'selected-work-1',
                'image' => '/images/asphalt-roofing/brick-home-asphalt-roof.webp',
                'image_alt' => 'Brick home with a charcoal architectural asphalt shingle roof',
                'image_w' => 1206,
                'image_h' => 660,
            ],
            [
                'id' => 'selected-work-2',
                'image' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
                'image_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
                'image_w' => 1206,
                'image_h' => 557,
            ],
            [
                'id' => 'selected-work-3',
                'image' => '/images/remodeling/entry-portico-wood-door.webp',
                'image_alt' => 'Entry portico with stained wood ceiling and wood front door',
                'image_w' => 1144,
                'image_h' => 2000,
            ],
            [
                'id' => 'selected-work-4',
                'image' => '/images/bathrooms/bathroom-freestanding-tub.webp',
                'image_alt' => 'Remodeled bathroom with freestanding tub, white vanity and slate tile floor',
                'image_w' => 2000,
                'image_h' => 1500,
            ],
            [
                'id' => 'selected-work-5',
                'image' => '/images/decks/rear-deck-white-railing.webp',
                'image_alt' => 'Rear deck with white railings across the back of a home',
                'image_w' => 2000,
                'image_h' => 1125,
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
            'attributes' => self::originalGallery(),
            'footer' => self::originalFooterHtml(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::selectedWork();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        $footer = (string) ($settings['footer'] ?? '');
        if ($footer === '' || ! str_contains($footer, 'line-mask')) {
            $settings['footer'] = $defaults['footer'];
        }

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
            foreach ($settings['attributes'] as &$item) {
                $item['image'] = $media->normalizeUrl($item['image'] ?? null);
            }
            unset($item);
        }

        return $settings;
    }
}
