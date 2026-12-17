<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\OurApproachContent;
use Illuminate\Database\Seeder;

class CmsHomeOurApproachSeeder extends Seeder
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
                'slug' => 'our-approach',
            ],
            [
                'name' => 'Our Approach',
                'type' => 'our_approach',
                'sort_order' => 2,
                'status' => 'active',
                'settings' => OurApproachContent::defaultSettings(),
            ]
        );

        // Migrate legacy/empty payloads only; do not blank out administrator edits.
        $migrated = OurApproachContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
