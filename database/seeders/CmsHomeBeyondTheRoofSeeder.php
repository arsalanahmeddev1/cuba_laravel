<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\BeyondTheRoofContent;
use Illuminate\Database\Seeder;

class CmsHomeBeyondTheRoofSeeder extends Seeder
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
                'slug' => 'beyond-the-roof',
            ],
            [
                'name' => 'Beyond the Roof',
                'type' => 'beyond_the_roof',
                'sort_order' => 6,
                'status' => 'active',
                'settings' => BeyondTheRoofContent::defaultSettings(),
            ]
        );

        $migrated = BeyondTheRoofContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
