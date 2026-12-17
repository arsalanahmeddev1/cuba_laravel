<?php

namespace Database\Seeders;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\AboutHeroContent;
use App\Services\Cms\AboutIntroContent;
use App\Services\Cms\AboutLogoContent;
use App\Services\Cms\AboutValuesContent;
use Illuminate\Database\Seeder;

class CmsAboutPageSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'About',
                'status' => 'active',
                'meta_title' => 'About Us',
                'meta_description' => 'About San Souci Roofing & General Contracting, a division of San Souci Custom Carpentry & Snow Removal Inc.',
            ]
        );

        $this->seedSection($page, 'about-hero', 'Page Hero', 'about_hero', 1, AboutHeroContent::defaultSettings(), fn (array $s) => AboutHeroContent::migrateSettings($s));
        $this->seedSection($page, 'about-intro', 'Who We Are', 'about_intro', 2, AboutIntroContent::defaultSettings(), fn (array $s) => AboutIntroContent::migrateSettings($s));
        $this->seedSection($page, 'about-values', 'Values', 'about_values', 3, AboutValuesContent::defaultSettings(), fn (array $s) => AboutValuesContent::migrateSettings($s));
        $this->seedSection($page, 'about-logo', 'Logo Band', 'about_logo', 4, AboutLogoContent::defaultSettings(), fn (array $s) => AboutLogoContent::migrateSettings($s));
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
