<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\PropertyDamageContent;
use Illuminate\Database\Seeder;

class CmsHomePropertyDamageSeeder extends Seeder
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
                'slug' => 'property-damage-restoration',
            ],
            [
                'name' => 'Property Damage & Restoration',
                'type' => 'property_damage_restoration',
                'sort_order' => 4,
                'status' => 'active',
                'settings' => PropertyDamageContent::defaultSettings(),
            ]
        );

        $migrated = PropertyDamageContent::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
