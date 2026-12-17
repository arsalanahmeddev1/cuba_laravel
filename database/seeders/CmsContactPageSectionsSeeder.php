<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\ContactContent;
use Illuminate\Database\Seeder;

class CmsContactPageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact',
                'status' => 'active',
                'meta_title' => 'Request an Estimate',
                'meta_description' => 'Request a roofing or contracting estimate from San Souci Roofing & General Contracting. Tell us about your project.',
            ]
        );

        $section = CmsPageSection::query()->firstOrCreate(
            [
                'cms_page_id' => $page->id,
                'slug' => 'contact-intro',
            ],
            [
                'name' => 'Contact Intro',
                'type' => 'contact_intro',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => ContactContent::defaultSettings(),
            ]
        );

        $migrated = ContactContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
