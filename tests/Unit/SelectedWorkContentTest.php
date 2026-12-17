<?php

namespace Tests\Unit;

use App\Services\Cms\SelectedWorkContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SelectedWorkContentTest extends TestCase
{
    #[Test]
    public function default_settings_match_static_frontend(): void
    {
        $settings = SelectedWorkContent::defaultSettings();

        $this->assertStringContainsString('Selected work', $settings['content']);
        $this->assertStringContainsString('A Selection of', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertStringContainsString('/our-work', $settings['content']);
        $this->assertStringContainsString('WITHOUT CARE', $settings['footer']);
        $this->assertCount(5, $settings['attributes']);
        $this->assertSame('/images/asphalt-roofing/brick-home-asphalt-roof.webp', $settings['attributes'][0]['image']);
        $this->assertSame('/images/decks/rear-deck-white-railing.webp', $settings['attributes'][4]['image']);
    }

    #[Test]
    public function migrate_preserves_admin_edits(): void
    {
        $custom = [
            'content' => '<div class="flex"><h2><span class="line-mask"><span>Custom projects</span></span></h2></div>',
            'footer' => '<div><h2><span class="line-mask"><span>CUSTOM NOTE</span></span></h2></div>',
            'attributes' => [
                [
                    'id' => 'custom-1',
                    'image' => '/storage/custom.webp',
                    'image_alt' => 'Custom alt',
                    'image_w' => 800,
                    'image_h' => 600,
                ],
            ],
        ];

        $migrated = SelectedWorkContent::migrateSettings($custom);

        $this->assertStringContainsString('Custom projects', $migrated['content']);
        $this->assertStringContainsString('CUSTOM NOTE', $migrated['footer']);
        $this->assertCount(1, $migrated['attributes']);
        $this->assertSame('/storage/custom.webp', $migrated['attributes'][0]['image']);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = SelectedWorkContent::migrateSettings([]);

        $this->assertStringContainsString('Selected work', $migrated['content']);
        $this->assertStringContainsString('WITHOUT CARE', $migrated['footer']);
        $this->assertCount(5, $migrated['attributes']);
    }
}
