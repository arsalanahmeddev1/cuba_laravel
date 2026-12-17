<?php

namespace Tests\Unit;

use App\Services\Cms\HeroBannerContent;
use App\Services\Cms\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HeroBannerContentTest extends TestCase
{
    public function test_original_home_html_keeps_two_line_heading_structure(): void
    {
        $html = HeroBannerContent::originalHomeHtml();

        $this->assertStringContainsString('line-mask', $html);
        $this->assertStringContainsString('Roofing Built on Craftsmanship.', $html);
        $this->assertStringContainsString('General Contracting Built on Trust.', $html);
        $this->assertStringContainsString('text-[2.6rem]', $html);
        $this->assertStringContainsString('max-w-full', $html);
        $this->assertStringContainsString('Request an Estimate', $html);
        $this->assertStringContainsString('Explore Our Work', $html);
        $this->assertStringContainsString('href="/contact"', $html);
        $this->assertStringContainsString('href="/our-work"', $html);
    }

    public function test_migrate_upgrades_legacy_content_without_line_mask(): void
    {
        $settings = HeroBannerContent::migrateSettings([
            'content' => '<h1>Roofing Built on Craftsmanship.<br>General Contracting Built on Trust.</h1>',
            'buttons' => [
                ['label' => 'Request an Estimate', 'url' => '/contact'],
                ['label' => 'Explore Our Work', 'url' => '/our-work'],
            ],
        ]);

        $this->assertStringContainsString('line-mask', $settings['content']);
        $this->assertSame([], $settings['buttons']);
    }

    public function test_sanitizer_allows_cta_markup_and_strips_scripts(): void
    {
        $sanitizer = new HtmlSanitizer();
        $dirty = HeroBannerContent::originalHomeHtml().'<script>alert(1)</script><a href="javascript:alert(1)" onclick="x()">Bad</a>';
        $clean = $sanitizer->sanitize($dirty);

        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('onclick=', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringContainsString('line-mask', $clean);
        $this->assertStringContainsString('Request an Estimate', $clean);
    }
}
