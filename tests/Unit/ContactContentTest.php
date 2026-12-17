<?php

namespace Tests\Unit;

use App\Services\Cms\ContactContent;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactContentTest extends TestCase
{
    #[Test]
    public function defaults_match_static_frontend(): void
    {
        $settings = ContactContent::defaultSettings();

        $this->assertStringContainsString('Request an estimate', $settings['content']);
        $this->assertStringContainsString('Tell us about', $settings['content']);
        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertCount(3, $settings['attributes']);
        $this->assertSame('Send us your project details', $settings['attributes'][0]['text']);
    }

    #[Test]
    public function migrate_fills_empty_payload(): void
    {
        $migrated = ContactContent::migrateSettings([]);

        $this->assertStringContainsString('Request an estimate', $migrated['content']);
        $this->assertCount(3, $migrated['attributes']);
    }
}
