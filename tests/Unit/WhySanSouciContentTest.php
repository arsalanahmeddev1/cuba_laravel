<?php

namespace Tests\Unit;

use App\Services\Cms\WhySanSouciContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class WhySanSouciContentTest extends TestCase
{
    #[Test]
    public function default_settings_match_static_frontend(): void
    {
        $settings = WhySanSouciContent::defaultSettings();

        $this->assertStringContainsString('Why San Souci', $settings['content']);
        $this->assertStringContainsString('The right approach', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertSame('/images/copper-roofing/copper-chimney-cap-lake.webp', $settings['media_path']);
        $this->assertSame(1206, $settings['media_w']);
        $this->assertSame(830, $settings['media_h']);
        $this->assertCount(4, $settings['attributes']);
        $this->assertSame('Roofing-first expertise', $settings['attributes'][0]['title']);
        $this->assertSame('Respect for your property', $settings['attributes'][3]['title']);
    }

    #[Test]
    public function migrate_preserves_admin_edits(): void
    {
        $custom = [
            'content' => '<div class="max-w-3xl"><p class="eyebrow">Custom</p><h2><span class="line-mask"><span>Custom heading</span></span></h2></div>',
            'media_path' => '/storage/custom.webp',
            'media_alt' => 'Custom alt',
            'media_w' => 800,
            'media_h' => 600,
            'attributes' => [
                [
                    'id' => 'custom-1',
                    'title' => 'Custom feature',
                    'description' => 'Custom description',
                ],
            ],
        ];

        $migrated = WhySanSouciContent::migrateSettings($custom);

        $this->assertStringContainsString('Custom heading', $migrated['content']);
        $this->assertSame('/storage/custom.webp', $migrated['media_path']);
        $this->assertCount(1, $migrated['attributes']);
        $this->assertSame('Custom feature', $migrated['attributes'][0]['title']);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = WhySanSouciContent::migrateSettings([]);

        $this->assertStringContainsString('Why San Souci', $migrated['content']);
        $this->assertCount(4, $migrated['attributes']);
        $this->assertNotEmpty($migrated['media_path']);
    }

    #[Test]
    public function migrate_preserves_intentional_image_removal(): void
    {
        $migrated = WhySanSouciContent::migrateSettings([
            'content' => '<div><h2><span class="line-mask"><span>Kept</span></span></h2></div>',
            'media_path' => null,
            'attributes' => WhySanSouciContent::originalAttributes(),
        ]);

        $this->assertNull($migrated['media_path']);
        $this->assertStringContainsString('Kept', $migrated['content']);
    }
}
