<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class OurApproachContent
{
    /**
     * Left column HTML matching the original Home brand-introduction markup
     * (experience line, eyebrow, line-mask heading). Logo image stays a media field.
     */
    public static function originalLeftHtml(): string
    {
        return <<<'HTML'
<p class="mt-5 border-t border-border pt-4 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-muted-foreground">30 Years of Experience</p>
<p class="eyebrow text-accent reveal">Our approach</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Your property matters.</span></span>
<span class="line-mask"><span style="--d: 110ms">Your project deserves</span></span>
<span class="line-mask"><span style="--d: 220ms">real attention.</span></span>
</h2>
HTML;
    }

    /**
     * Right column copy + About CTA (list is managed via attributes repeater).
     */
    public static function originalRightHtml(): string
    {
        return <<<'HTML'
<p>Our team brings craftsmanship, care, and attention to every project.</p>
<a class="link-underline inline-block text-sm font-semibold uppercase tracking-[0.18em] text-foreground" href="/about">About San Souci</a>
HTML;
    }

    /**
     * @return list<array{id: string, text: string}>
     */
    public static function originalAttributes(): array
    {
        $labels = ['ROOFING', 'SIDING', 'NEW CONSTRUCTION', 'ADDITIONS', 'DECKS'];

        return array_map(
            fn (string $text, int $index) => [
                'id' => 'approach-service-'.($index + 1),
                'text' => $text,
            ],
            $labels,
            array_keys($labels)
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'logo_path' => '/logo/san-souci-logo.png',
            'logo_alt' => 'San Souci Roofing & General Contracting',
            'left_content' => self::originalLeftHtml(),
            'right_content' => self::originalRightHtml(),
            'attributes' => self::originalAttributes(),
        ];
    }

    /**
     * Upgrade empty/legacy payloads without wiping administrator edits.
     *
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::ourApproach();
        $normalizer = new AttributeNormalizer;

        $media = app(PageMediaService::class);

        if (! filled($settings['logo_path'] ?? null)) {
            $settings['logo_path'] = $defaults['logo_path'];
        } else {
            $settings['logo_path'] = $media->normalizeUrl($settings['logo_path']) ?? $settings['logo_path'];
        }

        if (! filled($settings['logo_alt'] ?? null)) {
            $settings['logo_alt'] = $defaults['logo_alt'];
        }

        $left = (string) ($settings['left_content'] ?? '');
        if ($left === '' || ! str_contains($left, 'line-mask')) {
            $settings['left_content'] = $defaults['left_content'];
        }

        $right = (string) ($settings['right_content'] ?? '');
        if ($right === '') {
            $settings['right_content'] = $defaults['right_content'];
        }

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes'])) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
        }

        return $settings;
    }
}
