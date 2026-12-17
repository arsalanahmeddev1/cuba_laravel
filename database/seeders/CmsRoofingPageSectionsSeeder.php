<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\RoofingCtaContent;
use App\Services\Cms\RoofingFaqContent;
use App\Services\Cms\RoofingHeroContent;
use App\Services\Cms\RoofingListingsContent;
use App\Services\Cms\RoofingProjectsContent;
use Illuminate\Database\Seeder;

class CmsRoofingPageSectionsSeeder extends Seeder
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

        $this->seedSection($page, 'roofing-hero', 'Page Hero', 'roofing_hero', 1, RoofingHeroContent::defaultSettings(), RoofingHeroContent::class);
        $this->seedSection($page, 'roofing-listings', 'Roofing Listings', 'roofing_listings', 2, RoofingListingsContent::defaultSettings(), RoofingListingsContent::class);
        $this->seedSection($page, 'roofing-projects', 'Roofing Projects', 'roofing_projects', 3, RoofingProjectsContent::defaultSettings(), RoofingProjectsContent::class);
        $this->seedSection($page, 'roofing-faq', 'Questions', 'roofing_faq', 4, RoofingFaqContent::defaultSettings(), RoofingFaqContent::class);
        $this->seedSection($page, 'roofing-cta', 'Estimate CTA', 'roofing_cta', 5, RoofingCtaContent::defaultSettings(), RoofingCtaContent::class);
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

        // Keep order aligned with the frontend without wiping admin content.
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
