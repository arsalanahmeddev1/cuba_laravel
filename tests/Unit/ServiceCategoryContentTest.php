<?php

namespace Tests\Unit;

use App\Services\Cms\EstimateCtaContent;
use App\Services\Cms\ServiceCategoryContent;
use PHPUnit\Framework\TestCase;

class ServiceCategoryContentTest extends TestCase
{
    public function test_defaults_cover_nav_categories(): void
    {
        $defaults = ServiceCategoryContent::allDefaults();

        foreach ([
            'general-contracting',
            'new-construction',
            'remodeling',
            'siding',
            'decks',
            'snow-removal',
            'restoration',
        ] as $slug) {
            $this->assertArrayHasKey($slug, $defaults);
            $this->assertNotSame('', $defaults[$slug]['hero_eyebrow'] ?? '');
        }

        $this->assertNotEmpty($defaults['general-contracting']['services']);
        $this->assertNotEmpty($defaults['general-contracting']['related']);
        $this->assertNotEmpty($defaults['general-contracting']['gallery']);
    }

    public function test_estimate_cta_frontend_payload(): void
    {
        $payload = EstimateCtaContent::toFrontend(EstimateCtaContent::defaultSettings());

        $this->assertSame('Request an estimate', $payload['eyebrow']);
        $this->assertCount(2, $payload['title']);
        $this->assertSame('/contact', $payload['buttonUrl']);
        $this->assertNotSame('', $payload['buttonLabel']);
    }
}
