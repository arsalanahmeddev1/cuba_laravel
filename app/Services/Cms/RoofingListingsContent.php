<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class RoofingListingsContent
{
    /**
     * Original roofing specialties — homepage card fields + detail fields for /roofing.
     * First three are featured on the homepage (exact Home.tsx card copy/images).
     *
     * @return list<array<string, mixed>>
     */
    public static function originalItems(): array
    {
        return [
            [
                'id' => 'cedar-shake',
                'title' => 'Cedar Shake',
                'description' => 'Natural wood with texture and depth that weathers into a soft, silvered character over time.',
                'image' => '/images/cedar-shake/cedar-shake-estate-aerial.webp',
                'image_alt' => 'Aerial view of a shingle-style home with a natural cedar shake roof and brick chimneys',
                'image_w' => 1206,
                'image_h' => 818,
                'url' => '/roofing#cedar-shake',
                'featured' => true,
                'heading_lines' => "Natural texture,\nlasting character.",
                'body' => "Cedar shake brings a warmth and depth that few roofing materials can match. Each shake is unique, so the finished roof has an organic, hand-built quality that suits traditional, coastal and shingle-style homes.\n\nOver time, cedar naturally weathers from honey tones toward a soft silver-gray — part of the appeal for many homeowners.",
                'points' => "Suits traditional and shingle-style architecture\nDistinctive texture and shadow lines\nCareful detailing at valleys, dormers and towers",
                'short' => 'cedar shake',
                'second_image' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
                'second_image_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
                'second_image_w' => 1206,
                'second_image_h' => 557,
            ],
            [
                'id' => 'asphalt',
                'title' => 'Architectural Asphalt',
                'description' => 'Dimensional shingles that add shadow lines and a tailored look across a wide range of homes.',
                'image' => '/images/asphalt-roofing/asphalt-roof-aerial.webp',
                'image_alt' => 'Aerial view of a gray architectural asphalt roof on a two-story home',
                'image_w' => 1206,
                'image_h' => 648,
                'url' => '/roofing#asphalt',
                'featured' => true,
                'heading_lines' => "Dimension and depth\nfor every style of home.",
                'body' => "Architectural (dimensional) asphalt shingles are layered to create depth and shadow, giving a roof more visual interest than flat three-tab shingles.\n\nAvailable in a broad range of colors, they adapt well to colonials, ranches, brick homes and contemporary designs alike.",
                'points' => "Layered, dimensional appearance\nWide range of colors and profiles\nA practical choice for many homes",
                'short' => 'asphalt roofing',
                'second_image' => '/images/asphalt-roofing/brick-home-asphalt-roof.webp',
                'second_image_alt' => 'Brick home with a charcoal architectural asphalt shingle roof',
                'second_image_w' => 1206,
                'second_image_h' => 660,
            ],
            [
                'id' => 'copper',
                'title' => 'Copper & Custom Flashing',
                'description' => 'Hand-formed copper details at chimneys and transitions — functional work that also finishes the roofline.',
                'image' => '/images/copper-roofing/copper-chimney-flashing.webp',
                'image_alt' => 'Custom copper flashing wrapping the base of a brick chimney',
                'image_w' => 1206,
                'image_h' => 860,
                'url' => '/roofing#copper',
                'featured' => true,
                'heading_lines' => "A material that\nfinishes a home.",
                'body' => "Copper is chosen for its beauty as much as its function. Used on bays, porch roofs, cupolas and accents, it begins with a bright metallic glow and develops a natural patina over the years.\n\nCopper work calls for careful forming and joining — it's craft-driven work we take pride in.",
                'points' => "Accent roofs, bays and cupolas\nDevelops a natural patina over time\nFormed and fitted with precision",
                'short' => 'copper roofing',
                'second_image' => '/images/copper-roofing/copper-chimney-cap-lake.webp',
                'second_image_alt' => 'Brick chimney with copper flashing and cap overlooking a lake',
                'second_image_w' => 1206,
                'second_image_h' => 830,
            ],
            [
                'id' => 'flashing',
                'title' => 'Custom Copper Flashing & Details',
                'description' => 'Custom copper flashing at chimneys, walls and roof transitions — formed to fit the conditions on site.',
                'image' => '/images/copper-roofing/copper-chimney-flashing.webp',
                'image_alt' => 'Custom copper flashing wrapping the base of a brick chimney',
                'image_w' => 1206,
                'image_h' => 860,
                'url' => '/roofing#flashing',
                'featured' => false,
                'heading_lines' => "The details that\nprotect the roofline.",
                'body' => "Flashing is where roofs meet chimneys, walls and transitions — the places water looks for a way in. Custom copper flashing handles that job while adding a refined finish to the roofline.\n\nEvery chimney and transition is a little different, so we form flashing to fit the conditions on site.",
                'points' => "Chimney flashing and crickets\nWall and roof-to-roof transitions\nFormed to fit each condition",
                'short' => 'copper flashing',
                'second_image' => null,
                'second_image_alt' => null,
                'second_image_w' => null,
                'second_image_h' => null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'attributes' => self::originalItems(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $schema = SectionAttributeRegistry::roofingListings();
        $normalizer = new AttributeNormalizer;
        $media = app(PageMediaService::class);

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = self::originalItems();
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
            foreach ($settings['attributes'] as &$item) {
                $item['image'] = $media->normalizeUrl($item['image'] ?? null);
                $item['second_image'] = $media->normalizeUrl($item['second_image'] ?? null);
            }
            unset($item);
        }

        return $settings;
    }
}
