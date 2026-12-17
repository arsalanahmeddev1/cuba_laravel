<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class RoofingProjectsContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-accent">Roofing projects</p>
<h2 class="mb-12 mt-5 text-4xl sm:text-5xl">
<span class="line-mask"><span style="--d: 0ms">Everyday homes.</span></span>
<span class="line-mask"><span style="--d: 110ms">Specialized details.</span></span>
</h2>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalGallery(): array
    {
        return [
            [
                'id' => 'roofing-gallery-1',
                'image' => '/images/asphalt-roofing/asphalt-roof-aerial.webp',
                'image_alt' => 'Aerial view of a gray architectural asphalt roof on a two-story home',
                'image_w' => 1206,
                'image_h' => 648,
            ],
            [
                'id' => 'roofing-gallery-2',
                'image' => '/images/asphalt-roofing/brick-home-asphalt-roof.webp',
                'image_alt' => 'Brick home with a charcoal architectural asphalt shingle roof',
                'image_w' => 1206,
                'image_h' => 660,
            ],
            [
                'id' => 'roofing-gallery-3',
                'image' => '/images/asphalt-roofing/architectural-shingles-chimney.webp',
                'image_alt' => 'Architectural asphalt shingles meeting a stone chimney on a white home',
                'image_w' => 1206,
                'image_h' => 764,
            ],
            [
                'id' => 'roofing-gallery-4',
                'image' => '/images/cedar-shake/cedar-shake-estate-aerial.webp',
                'image_alt' => 'Aerial view of a shingle-style home with a natural cedar shake roof and brick chimneys',
                'image_w' => 1206,
                'image_h' => 818,
            ],
            [
                'id' => 'roofing-gallery-5',
                'image' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
                'image_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
                'image_w' => 1206,
                'image_h' => 557,
            ],
            [
                'id' => 'roofing-gallery-6',
                'image' => '/images/copper-roofing/copper-chimney-flashing.webp',
                'image_alt' => 'Custom copper flashing wrapping the base of a brick chimney',
                'image_w' => 1206,
                'image_h' => 860,
            ],
            [
                'id' => 'roofing-gallery-7',
                'image' => '/images/copper-roofing/copper-chimney-cap-lake.webp',
                'image_alt' => 'Brick chimney with copper flashing and cap overlooking a lake',
                'image_w' => 1206,
                'image_h' => 830,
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
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::roofingProjects();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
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
