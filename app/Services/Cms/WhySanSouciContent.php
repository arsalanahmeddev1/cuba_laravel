<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class WhySanSouciContent
{
    /**
     * SectionHead markup from the homepage Why San Souci block.
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="max-w-3xl">
<p class="eyebrow text-accent">Why San Souci</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">The right approach</span></span>
<span class="line-mask"><span style="--d: 110ms">for your property.</span></span>
</h2>
</div>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalAttributes(): array
    {
        return [
            [
                'id' => 'why-san-souci-1',
                'title' => 'Roofing-first expertise',
                'description' => 'Specialized experience in cedar shake, architectural asphalt and copper work — the details that set a roof apart.',
            ],
            [
                'id' => 'why-san-souci-2',
                'title' => 'One contractor, broader capability',
                'description' => 'Siding, carpentry, remodeling and new construction handled by the same team that understands the roof above it.',
            ],
            [
                'id' => 'why-san-souci-3',
                'title' => 'Clear communication',
                'description' => 'Straightforward conversations about scope, materials and next steps — without pressure.',
            ],
            [
                'id' => 'why-san-souci-4',
                'title' => 'Respect for your property',
                'description' => "We treat your home with the care we'd expect for our own.",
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
            'media_path' => '/images/copper-roofing/copper-chimney-cap-lake.webp',
            'media_alt' => 'Brick chimney with copper flashing and cap overlooking a lake',
            'media_w' => 1206,
            'media_h' => 830,
            'attributes' => self::originalAttributes(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::whySanSouci();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        if (! array_key_exists('media_path', $settings)) {
            $settings['media_path'] = $defaults['media_path'];
            $settings['media_alt'] = $defaults['media_alt'];
            $settings['media_w'] = $defaults['media_w'];
            $settings['media_h'] = $defaults['media_h'];
        } elseif (filled($settings['media_path'])) {
            $settings['media_path'] = $media->normalizeUrl($settings['media_path']);
            $settings['media_alt'] = $settings['media_alt'] ?? $defaults['media_alt'];
            $settings['media_w'] = $settings['media_w'] ?? $defaults['media_w'];
            $settings['media_h'] = $settings['media_h'] ?? $defaults['media_h'];
        } else {
            // Preserve intentional removal (do not re-seed the default image).
            $settings['media_path'] = null;
        }

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
        }

        return $settings;
    }
}
