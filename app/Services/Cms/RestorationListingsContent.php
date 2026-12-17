<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class RestorationListingsContent
{
    /**
     * Page blocks (array order) + homepage card fields (featured_order).
     * Homepage Property Damage cards use featured items sorted by featured_order.
     *
     * @return list<array<string, mixed>>
     */
    public static function originalItems(): array
    {
        return [
            [
                'id' => 'water-damage',
                'title' => 'Water damage',
                'home_title' => 'Water Damage Services',
                'description' => 'Roof leaks, affected finishes, and the repairs needed around them.',
                'url' => '/restoration#water-damage',
                'featured' => true,
                'featured_order' => 2,
                'heading_lines' => "Repair what\nthe water reached.",
                'body' => "We assess the affected areas, remove and replace damaged materials and repair the source where it's part of our work, such as roofing and flashing.",
                'points' => "Assessment of affected areas\nRemoval and replacement of damaged materials\nRoof and flashing repairs at the source",
            ],
            [
                'id' => 'mold-related',
                'title' => 'Mold-related services',
                'home_title' => 'Mold-Related Services',
                'description' => 'Discuss moisture concerns and visible mold so we can clarify the appropriate scope.',
                'url' => '/restoration#mold-related',
                'featured' => true,
                'featured_order' => 3,
                'heading_lines' => "A clear conversation\nabout moisture and mold.",
                'body' => 'Tell us about visible mold or ongoing moisture. We’ll discuss the situation and clarify which work is appropriate before agreeing a repair scope.',
                'points' => '',
            ],
            [
                'id' => 'fire-damage',
                'title' => 'Fire damage services',
                'home_title' => 'Fire Damage Services',
                'description' => 'Tell us about fire-related damage and ask which repair work we can undertake.',
                'url' => '/restoration#fire-damage',
                'featured' => true,
                'featured_order' => 4,
                'heading_lines' => "Talk through\nthe work ahead.",
                'body' => 'Share the details of fire-related damage to your property. We’ll discuss which building repairs we can undertake and what the next steps involve.',
                'points' => '',
            ],
            [
                'id' => 'insurance-claims',
                'title' => 'Insurance claims assistance',
                'home_title' => 'Insurance Claims Assistance',
                'description' => 'Help documenting property damage and proposed repair work for your insurer.',
                'url' => '/restoration#insurance-claims',
                'featured' => true,
                'featured_order' => 1,
                'heading_lines' => "Help with\nthe paperwork side.",
                'body' => 'We can help document the damage and the work required, so you have clear information to share with your insurance company. We do not act as insurance adjusters or guarantee claim approval.',
                'points' => '',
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
        $schema = SectionAttributeRegistry::restorationListings();
        $normalizer = new AttributeNormalizer;

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = self::originalItems();
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
        }

        return $settings;
    }
}
