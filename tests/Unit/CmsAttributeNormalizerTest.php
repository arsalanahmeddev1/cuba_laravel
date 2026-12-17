<?php

namespace Tests\Unit;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use App\Services\Cms\OurApproachContent;
use PHPUnit\Framework\TestCase;

class CmsAttributeNormalizerTest extends TestCase
{
    public function test_it_preserves_order_and_drops_blank_rows(): void
    {
        $schema = SectionAttributeRegistry::ourApproach();
        $normalizer = new AttributeNormalizer;

        $result = $normalizer->normalize([
            ['text' => 'ROOFING'],
            ['id' => 'keep', 'text' => ''],
            ['id' => 'decks', 'text' => 'DECKS'],
        ], $schema);

        $this->assertCount(2, $result);
        $this->assertSame('ROOFING', $result[0]['text']);
        $this->assertSame('DECKS', $result[1]['text']);
        $this->assertSame('decks', $result[1]['id']);
        $this->assertNotEmpty($result[0]['id']);
    }

    public function test_our_approach_defaults_match_static_frontend(): void
    {
        $settings = OurApproachContent::defaultSettings();

        $this->assertSame('/logo/san-souci-logo.png', $settings['logo_path']);
        $this->assertStringContainsString('line-mask', $settings['left_content']);
        $this->assertStringContainsString('30 Years of Experience', $settings['left_content']);
        $this->assertStringContainsString('About San Souci', $settings['right_content']);
        $this->assertSame(
            ['ROOFING', 'SIDING', 'NEW CONSTRUCTION', 'ADDITIONS', 'DECKS'],
            array_column($settings['attributes'], 'text')
        );
    }

    public function test_migrate_keeps_empty_attributes_array(): void
    {
        $migrated = OurApproachContent::migrateSettings([
            'logo_path' => '/logo/san-souci-logo.png',
            'logo_alt' => 'San Souci',
            'left_content' => OurApproachContent::originalLeftHtml(),
            'right_content' => OurApproachContent::originalRightHtml(),
            'attributes' => [],
        ]);

        $this->assertSame([], $migrated['attributes']);
    }

    public function test_roofing_listings_seed_features_three_home_items(): void
    {
        $items = \App\Services\Cms\RoofingListingsContent::originalItems();
        $featured = array_values(array_filter($items, fn (array $item) => ($item['featured'] ?? false) === true));

        $this->assertCount(4, $items);
        $this->assertCount(3, $featured);
        $this->assertSame(
            ['Cedar Shake', 'Architectural Asphalt', 'Copper & Custom Flashing'],
            array_column($featured, 'title')
        );
    }
}
