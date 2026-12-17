<?php

namespace Tests\Unit;

use App\Services\Cms\HowProjectsWorkContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HowProjectsWorkContentTest extends TestCase
{
    #[Test]
    public function default_settings_match_static_frontend(): void
    {
        $settings = HowProjectsWorkContent::defaultSettings();

        $this->assertStringContainsString('How projects work', $settings['content']);
        $this->assertStringContainsString('Thoughtful work.', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertCount(4, $settings['attributes']);
        $this->assertSame('Conversation', $settings['attributes'][0]['title']);
        $this->assertSame('Craftsmanship', $settings['attributes'][3]['title']);
    }

    #[Test]
    public function migrate_preserves_admin_edits(): void
    {
        $custom = [
            'content' => '<div class="max-w-3xl"><h2><span class="line-mask"><span>Custom process</span></span></h2></div>',
            'attributes' => [
                [
                    'id' => 'custom-1',
                    'title' => 'Custom step',
                    'description' => 'Custom description',
                ],
            ],
        ];

        $migrated = HowProjectsWorkContent::migrateSettings($custom);

        $this->assertStringContainsString('Custom process', $migrated['content']);
        $this->assertCount(1, $migrated['attributes']);
        $this->assertSame('Custom step', $migrated['attributes'][0]['title']);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = HowProjectsWorkContent::migrateSettings([]);

        $this->assertStringContainsString('How projects work', $migrated['content']);
        $this->assertCount(4, $migrated['attributes']);
    }
}
