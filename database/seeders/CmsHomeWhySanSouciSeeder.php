<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\WhySanSouciContent;
use Illuminate\Database\Seeder;

class CmsHomeWhySanSouciSeeder extends Seeder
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
                'slug' => 'why-san-souci',
            ],
            [
                'name' => 'Why San Souci',
                'type' => 'why_san_souci',
                'sort_order' => 5,
                'status' => 'active',
                'settings' => WhySanSouciContent::defaultSettings(),
            ]
        );

        $migrated = WhySanSouciContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
