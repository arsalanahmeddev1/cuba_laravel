<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\RoofingListingsContent;
use Illuminate\Database\Seeder;

class CmsRoofingListingsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'roofing'],
            [
                'title' => 'Roofing Services',
                'status' => 'active',
                'meta_title' => 'Roofing — Cedar Shake, Architectural Asphalt & Copper',
                'meta_description' => 'Cedar shake roofing, architectural asphalt roofing, copper roofing and custom copper flashing from San Souci Roofing & General Contracting.',
            ]
        );

        $section = CmsPageSection::query()->firstOrCreate(
            [
                'cms_page_id' => $page->id,
                'slug' => 'roofing-listings',
            ],
            [
                'name' => 'Roofing Listings',
                'type' => 'roofing_listings',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => RoofingListingsContent::defaultSettings(),
            ]
        );

        $migrated = RoofingListingsContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
