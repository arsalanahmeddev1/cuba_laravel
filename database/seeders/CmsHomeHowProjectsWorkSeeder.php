<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\HowProjectsWorkContent;
use Illuminate\Database\Seeder;

class CmsHomeHowProjectsWorkSeeder extends Seeder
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
                'slug' => 'how-projects-work',
            ],
            [
                'name' => 'How Projects Work',
                'type' => 'how_projects_work',
                'sort_order' => 8,
                'status' => 'active',
                'settings' => HowProjectsWorkContent::defaultSettings(),
            ]
        );

        $migrated = HowProjectsWorkContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
