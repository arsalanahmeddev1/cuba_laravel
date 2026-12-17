<?php

namespace Tests\Unit;

use App\Services\Cms\BeyondTheRoofContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BeyondTheRoofContentTest extends TestCase
{
    #[Test]
    public function default_settings_match_static_frontend(): void
    {
        $settings = BeyondTheRoofContent::defaultSettings();

        $this->assertStringContainsString('Beyond the roof', $settings['content']);
        $this->assertStringContainsString('From the roof above you', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertCount(3, $settings['also_links']);
        $this->assertSame('/snow-removal', $settings['also_links'][2]['url']);
        $this->assertArrayNotHasKey('footer', $settings);
        $this->assertArrayNotHasKey('attributes', $settings);
    }

    #[Test]
    public function migrate_preserves_admin_edits(): void
    {
        $custom = [
            'content' => '<div class="max-w-3xl"><p class="eyebrow">Custom</p><h2><span class="line-mask"><span>Custom heading</span></span></h2></div>',
            'also_links' => [
                [
                    'id' => 'custom-link',
                    'title' => 'Custom link',
                    'url' => '/custom',
                ],
            ],
        ];

        $migrated = BeyondTheRoofContent::migrateSettings($custom);

        $this->assertStringContainsString('Custom heading', $migrated['content']);
        $this->assertCount(1, $migrated['also_links']);
        $this->assertSame('/custom', $migrated['also_links'][0]['url']);
        $this->assertArrayNotHasKey('footer', $migrated);
        $this->assertArrayNotHasKey('attributes', $migrated);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = BeyondTheRoofContent::migrateSettings([]);

        $this->assertStringContainsString('Beyond the roof', $migrated['content']);
        $this->assertCount(3, $migrated['also_links']);
        $this->assertSame('Water damage & mold-related services', $migrated['also_links'][0]['title']);
        $this->assertArrayNotHasKey('footer', $migrated);
    }

    #[Test]
    public function migrate_parses_legacy_footer_html(): void
    {
        $migrated = BeyondTheRoofContent::migrateSettings([
            'content' => BeyondTheRoofContent::originalContentHtml(),
            'footer' => '<div class="mt-14"><span>Also</span><a class="link-underline" href="/restoration">Water damage &amp; mold-related services</a><a href="/snow-removal">Snow removal</a></div>',
        ]);

        $this->assertCount(2, $migrated['also_links']);
        $this->assertSame('Water damage & mold-related services', $migrated['also_links'][0]['title']);
        $this->assertSame('/restoration', $migrated['also_links'][0]['url']);
        $this->assertSame('/snow-removal', $migrated['also_links'][1]['url']);
        $this->assertArrayNotHasKey('footer', $migrated);
    }
}
