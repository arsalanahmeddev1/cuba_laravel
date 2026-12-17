<?php

namespace Tests\Unit;

use App\Services\Cms\PropertyDamageContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PropertyDamageContentTest extends TestCase
{
    #[Test]
    public function default_settings_include_intro_and_disclaimer_only(): void
    {
        $settings = PropertyDamageContent::defaultSettings();

        $this->assertStringContainsString('Property damage', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertStringContainsString('Claim decisions are made by your insurer', $settings['disclaimer']);
        $this->assertArrayNotHasKey('attributes', $settings);
    }

    #[Test]
    public function migrate_preserves_admin_copy_and_drops_legacy_attributes(): void
    {
        $custom = [
            'content' => '<div class="max-w-3xl"><p class="eyebrow">Custom</p><h2><span class="line-mask"><span>Custom heading</span></span></h2></div>',
            'disclaimer' => '<p class="mt-10">Custom disclaimer</p>',
            'attributes' => [
                [
                    'id' => 'legacy-1',
                    'title' => 'Legacy',
                    'description' => 'Legacy description',
                    'url' => '/restoration',
                ],
            ],
        ];

        $migrated = PropertyDamageContent::migrateSettings($custom);

        $this->assertStringContainsString('Custom heading', $migrated['content']);
        $this->assertStringContainsString('Custom disclaimer', $migrated['disclaimer']);
        $this->assertArrayNotHasKey('attributes', $migrated);
    }

    #[Test]
    public function migrate_fills_missing_disclaimer(): void
    {
        $migrated = PropertyDamageContent::migrateSettings([
            'content' => '<div><h2><span class="line-mask"><span>Kept</span></span></h2></div>',
        ]);

        $this->assertStringContainsString('Kept', $migrated['content']);
        $this->assertStringContainsString('Claim decisions', $migrated['disclaimer']);
    }
}
