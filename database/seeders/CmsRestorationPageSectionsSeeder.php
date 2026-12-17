<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\RestorationCtaContent;
use App\Services\Cms\RestorationHeroContent;
use App\Services\Cms\RestorationListingsContent;
use Illuminate\Database\Seeder;

class CmsRestorationPageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'restoration'],
            [
                'title' => 'Restoration Services',
                'status' => 'active',
                'meta_title' => 'Water Damage & Mold Services',
                'meta_description' => 'Water damage services, mold-related inquiries, fire damage inquiries and insurance claims assistance from San Souci Roofing & General Contracting.',
            ]
        );

        $this->seedSection($page, 'restoration-hero', 'Page Hero', 'restoration_hero', 1, RestorationHeroContent::defaultSettings(), RestorationHeroContent::class);
        $this->seedSection($page, 'restoration-listings', 'Service Listings', 'restoration_listings', 2, RestorationListingsContent::defaultSettings(), RestorationListingsContent::class);
        $this->seedSection($page, 'restoration-cta', 'Estimate CTA', 'restoration_cta', 3, RestorationCtaContent::defaultSettings(), RestorationCtaContent::class);
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  class-string  $contentClass
     */
    private function seedSection(
        CmsPage $page,
        string $slug,
        string $name,
        string $type,
        int $sortOrder,
        array $defaults,
        string $contentClass
    ): void {
        $section = CmsPageSection::query()->firstOrCreate(
            [
                'cms_page_id' => $page->id,
                'slug' => $slug,
            ],
            [
                'name' => $name,
                'type' => $type,
                'sort_order' => $sortOrder,
                'status' => 'active',
                'settings' => $defaults,
            ]
        );

        if ((int) $section->sort_order !== $sortOrder || $section->name !== $name) {
            $section->update([
                'sort_order' => $sortOrder,
                'name' => $section->name ?: $name,
            ]);
        }

        $migrated = $contentClass::migrateSettings($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
