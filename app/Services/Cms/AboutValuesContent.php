<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class AboutValuesContent
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function originalValues(): array
    {
        return [
            [
                'id' => 'about-value-1',
                'title' => 'Craftsmanship',
                'description' => 'We take pride in the details — the ones you see, and the ones behind the finished surface.',
            ],
            [
                'id' => 'about-value-2',
                'title' => 'Respect',
                'description' => 'Your home is treated carefully, and your questions get straight answers.',
            ],
            [
                'id' => 'about-value-3',
                'title' => 'Range',
                'description' => 'Roofing first, with the capability to handle the work around it.',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'attributes' => self::originalValues(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::aboutValues();
        $normalizer = new AttributeNormalizer;

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
        }

        return $settings;
    }
}
