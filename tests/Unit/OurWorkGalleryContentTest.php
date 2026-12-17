<?php

namespace Tests\Unit;

use App\Services\Cms\OurWorkGalleryContent;
use App\Services\Cms\OurWorkPageService;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OurWorkGalleryContentTest extends TestCase
{
    #[Test]
    public function default_gallery_matches_static_inventory(): void
    {
        $settings = OurWorkGalleryContent::defaultSettings();

        $this->assertCount(55, $settings['attributes']);
        $this->assertContains($settings['attributes'][0]['category'], array_keys(OurWorkGalleryContent::categoryOptions()));
        $this->assertNotEmpty($settings['attributes'][0]['image']);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = OurWorkGalleryContent::migrateSettings([]);

        $this->assertCount(55, $migrated['attributes']);
    }

    #[Test]
    public function filter_photos_supports_roofing_aggregate(): void
    {
        $service = app(OurWorkPageService::class);
        $photos = [
            ['src' => '/a.webp', 'alt' => 'a', 'w' => 1, 'h' => 1, 'category' => 'cedar-shake'],
            ['src' => '/b.webp', 'alt' => 'b', 'w' => 1, 'h' => 1, 'category' => 'siding'],
            ['src' => '/c.webp', 'alt' => 'c', 'w' => 1, 'h' => 1, 'category' => 'asphalt-roofing'],
        ];

        $this->assertCount(3, $service->filterPhotos($photos, 'all'));
        $this->assertCount(2, $service->filterPhotos($photos, 'roofing'));
        $this->assertCount(1, $service->filterPhotos($photos, 'siding'));
    }
}
