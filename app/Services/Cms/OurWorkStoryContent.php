<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class OurWorkStoryContent
{
    public static function commercialContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-accent">Commercial remodeling</p>
<h2 class="mb-10 mt-4 text-4xl">From preparation to finish.</h2>
HTML;
    }

    public static function barnContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-accent">Barn build</p>
<h2 class="mb-10 mt-4 text-4xl">From framing to finish.</h2>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalCommercialGallery(): array
    {
        return [
            [
                'id' => 'our-work-commercial-1',
                'image' => '/images/remodeling/commercial-exterior-before.webp',
                'image_alt' => 'Commercial storefront before exterior finishing',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-2',
                'image' => '/images/remodeling/commercial-interior-preparation.webp',
                'image_alt' => 'Commercial interior during preparation',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-3',
                'image' => '/images/remodeling/commercial-interior-work.webp',
                'image_alt' => 'Commercial interior with wall finishes in progress',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-4',
                'image' => '/images/remodeling/commercial-interior-progress.webp',
                'image_alt' => 'Commercial interior during installation',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-5',
                'image' => '/images/remodeling/commercial-counter-finished.webp',
                'image_alt' => 'Finished commercial counter and interior trim',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-6',
                'image' => '/images/remodeling/commercial-dining-finished.webp',
                'image_alt' => 'Finished dining space with painted paneling and trim',
                'image_w' => 299,
                'image_h' => 168,
            ],
            [
                'id' => 'our-work-commercial-7',
                'image' => '/images/remodeling/commercial-exterior-finished.webp',
                'image_alt' => 'Finished commercial storefront with wood trim',
                'image_w' => 299,
                'image_h' => 245,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalBarnGallery(): array
    {
        return [
            [
                'id' => 'our-work-barn-1',
                'image' => '/images/construction/barn-framing-on-slab.webp',
                'image_alt' => 'Barn frame under construction on a concrete slab with a ladder against the wall',
                'image_w' => 300,
                'image_h' => 225,
            ],
            [
                'id' => 'our-work-barn-2',
                'image' => '/images/construction/barn-interior-framing-scaffold.webp',
                'image_alt' => 'Interior of a barn frame with exposed rafters, scaffolding and a ladder',
                'image_w' => 225,
                'image_h' => 300,
            ],
            [
                'id' => 'our-work-barn-3',
                'image' => '/images/construction/barn-framing-with-equipment.webp',
                'image_alt' => 'Barn framing with a tractor and stacked lumber on a site with patchy snow',
                'image_w' => 300,
                'image_h' => 225,
            ],
            [
                'id' => 'our-work-barn-4',
                'image' => '/images/construction/barn-in-snow-weathered-siding.webp',
                'image_alt' => 'Weathered wood barn with snow on its roof in winter',
                'image_w' => 300,
                'image_h' => 225,
            ],
            [
                'id' => 'our-work-barn-5',
                'image' => '/images/construction/barn-finished-weathered-siding.webp',
                'image_alt' => 'Finished weathered wood barn with a gray asphalt shingle roof',
                'image_w' => 300,
                'image_h' => 225,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function commercialDefaults(): array
    {
        return [
            'content' => self::commercialContentHtml(),
            'attributes' => self::originalCommercialGallery(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function barnDefaults(): array
    {
        return [
            'content' => self::barnContentHtml(),
            'attributes' => self::originalBarnGallery(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @param  array<string, mixed>  $defaults
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings, array $defaults): array
    {
        $schema = SectionAttributeRegistry::ourWorkStory();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '') {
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
