<?php

namespace Tests\Unit;

use App\Services\Cms\AboutHeroContent;
use App\Services\Cms\AboutIntroContent;
use App\Services\Cms\AboutLogoContent;
use App\Services\Cms\AboutValuesContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AboutContentTest extends TestCase
{
    #[Test]
    public function defaults_match_static_frontend(): void
    {
        $hero = AboutHeroContent::defaultSettings();
        $intro = AboutIntroContent::defaultSettings();
        $values = AboutValuesContent::defaultSettings();
        $logo = AboutLogoContent::defaultSettings();

        $this->assertStringContainsString('About San Souci', $hero['content']);
        $this->assertStringContainsString('line-mask', $hero['content']);
        $this->assertSame('/images/remodeling/entry-portico-wood-door.webp', $hero['media_path']);

        $this->assertStringContainsString('Who we are', $intro['content']);
        $this->assertStringContainsString('Built on carpentry.', $intro['content']);
        $this->assertSame('/images/cedar-shake/cedar-shake-cupola-roof.webp', $intro['media_path']);

        $this->assertCount(3, $values['attributes']);
        $this->assertSame('Craftsmanship', $values['attributes'][0]['title']);

        $this->assertSame('/logo/san-souci-logo.png', $logo['media_path']);
        $this->assertStringContainsString('Custom Carpentry', $logo['content']);
    }

    #[Test]
    public function migrate_fills_empty_payloads(): void
    {
        $this->assertStringContainsString('About San Souci', AboutHeroContent::migrateSettings([])['content']);
        $this->assertCount(3, AboutValuesContent::migrateSettings([])['attributes']);
        $this->assertNotEmpty(AboutLogoContent::migrateSettings([])['media_path']);
    }
}
