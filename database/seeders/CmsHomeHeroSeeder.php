<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\HeroBannerContent;
use Illuminate\Database\Seeder;

class CmsHomeHeroSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'status' => 'active',
                'meta_title' => 'San Souci Roofing & General Contracting',
                'meta_description' => 'Roofing-led general contracting — cedar shake, asphalt, copper, siding, remodeling, decks and new construction.',
            ]
        );

        $section = CmsPageSection::query()->firstOrCreate(
            [
                'cms_page_id' => $page->id,
                'slug' => 'hero-banner',
            ],
            [
                'name' => 'Hero Banner',
                'type' => 'hero_banner',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => [
                    'template' => 'home',
                    'media_type' => 'image',
                    'media_path' => '/images/construction/barn-lake-home-hero.webp',
                    'title' => 'Welcome',
                    'content' => HeroBannerContent::originalHomeHtml(),
                    'buttons' => [],
                ],
            ]
        );

        // Migrate legacy payloads only; do not blank out good structured content.
        $migrated = HeroBannerContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
