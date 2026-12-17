<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\RoofingExpertiseContent;
use Illuminate\Database\Seeder;

class CmsHomeRoofingExpertiseSeeder extends Seeder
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
                'slug' => 'roofing-expertise',
            ],
            [
                'name' => 'Roofing Expertise',
                'type' => 'roofing_expertise',
                'sort_order' => 3,
                'status' => 'active',
                'settings' => RoofingExpertiseContent::defaultSettings(),
            ]
        );

        $migrated = RoofingExpertiseContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
