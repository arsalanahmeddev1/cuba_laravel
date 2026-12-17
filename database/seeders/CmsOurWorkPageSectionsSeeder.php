<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\OurWorkGalleryContent;
use App\Services\Cms\OurWorkHeroContent;
use App\Services\Cms\OurWorkStoryContent;
use Illuminate\Database\Seeder;

class CmsOurWorkPageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'our-work'],
            [
                'title' => 'Our Work',
                'status' => 'active',
                'meta_title' => 'Our Work — Project Gallery',
                'meta_description' => 'A curated gallery of San Souci projects: cedar shake, asphalt and copper roofing, siding, decks, new construction, remodeling and painting.',
            ]
        );

        $this->seedSection(
            $page,
            'our-work-hero',
            'Page Hero',
            'our_work_hero',
            1,
            OurWorkHeroContent::defaultSettings(),
            fn (array $s) => OurWorkHeroContent::migrateSettings($s)
        );

        $this->seedSection(
            $page,
            'our-work-commercial',
            'Commercial Story',
            'our_work_story',
            2,
            OurWorkStoryContent::commercialDefaults(),
            fn (array $s) => OurWorkStoryContent::migrateSettings($s, OurWorkStoryContent::commercialDefaults())
        );

        $this->seedSection(
            $page,
            'our-work-barn',
            'Barn Story',
            'our_work_story',
            3,
            OurWorkStoryContent::barnDefaults(),
            fn (array $s) => OurWorkStoryContent::migrateSettings($s, OurWorkStoryContent::barnDefaults())
        );

        $this->seedSection(
            $page,
            'our-work-gallery',
            'Project Gallery',
            'our_work_gallery',
            4,
            OurWorkGalleryContent::defaultSettings(),
            fn (array $s) => OurWorkGalleryContent::migrateSettings($s)
        );
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  callable(array<string, mixed>): array<string, mixed>  $migrate
     */
    private function seedSection(
        CmsPage $page,
        string $slug,
        string $name,
        string $type,
        int $sortOrder,
        array $defaults,
        callable $migrate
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

        $migrated = $migrate($section->settings ?? []);
        if ($migrated !== ($section->settings ?? [])) {
            $section->update(['settings' => $migrated]);
        }
    }
}
