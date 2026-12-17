<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\SelectedWorkContent;
use Illuminate\Database\Seeder;

class CmsHomeSelectedWorkSeeder extends Seeder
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
                'slug' => 'selected-work',
            ],
            [
                'name' => 'Selected Work',
                'type' => 'selected_work',
                'sort_order' => 7,
                'status' => 'active',
                'settings' => SelectedWorkContent::defaultSettings(),
            ]
        );

        $migrated = SelectedWorkContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
