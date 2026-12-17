<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\Attributes\AttributeSchema;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

/**
 * WordPress-style page templates: source page + editable section fields for Create Page.
 */
class PageTemplateBlueprintService
{
    /**
     * Canonical cms_pages.slug to clone from (null = synthetic default sections).
     *
     * @return array<string, string|null>
     */
    public function sourceSlugs(): array
    {
        return [
            'default' => null,
            'privacy' => null,
            'service-category' => null,
            'home' => 'home',
            'about' => 'about',
            'contact' => 'contact',
            'our-work' => 'our-work',
            'roofing' => 'roofing',
            'restoration' => 'restoration',
        ];
    }

    public function usesDefaultFields(string $template): bool
    {
        return in_array($template, ['default', 'privacy', 'service-category'], true);
    }

    /**
     * @return list<array{
     *   slug: string,
     *   name: string,
     *   type: string,
     *   sort_order: int,
     *   settings: array<string, mixed>,
     *   html_fields: list<string>,
     *   media_fields: list<string>,
     *   attribute_schema: ?AttributeSchema
     * }>
     */
    public function sectionsFor(string $template): array
    {
        if ($this->usesDefaultFields($template)) {
            return $this->defaultSections();
        }

        $sourceSlug = $this->sourceSlugs()[$template] ?? null;
        if (! $sourceSlug) {
            return $this->defaultSections();
        }

        $source = CmsPage::query()->where('slug', $sourceSlug)->first();
        if (! $source) {
            return $this->defaultSections();
        }

        $sections = [];
        foreach ($source->sections()->ordered()->get() as $section) {
            /** @var CmsPageSection $section */
            $settings = $this->migrateSettings($section);
            $sections[] = [
                'slug' => $section->slug,
                'name' => $section->name,
                'type' => $section->type,
                'sort_order' => (int) $section->sort_order,
                'settings' => $settings,
                'html_fields' => $this->htmlFieldsFor($section->type, $settings),
                'media_fields' => $this->mediaFieldsFor($section->type, $settings),
                'extra_fields' => $this->extraFieldsFor($section->type, $settings),
                'attribute_schema' => SectionAttributeRegistry::for($section->type),
            ];
        }

        return $sections;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function defaultSections(): array
    {
        return [
            [
                'slug' => 'hero-banner',
                'name' => 'Hero Banner',
                'type' => 'hero_banner',
                'sort_order' => 1,
                'settings' => [
                    'template' => 'default',
                    'media_type' => 'image',
                    'media_path' => '/images/construction/barn-lake-home-hero.webp',
                    'title' => '',
                    'content' => '<p class="eyebrow text-ink-foreground/70">Page</p><h1 class="mt-4 max-w-4xl text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl">Page title</h1>',
                ],
                'html_fields' => ['content'],
                'media_fields' => ['media_path'],
                'extra_fields' => ['title', 'media_type', 'template'],
                'attribute_schema' => null,
            ],
            [
                'slug' => 'page-body',
                'name' => 'Page Content',
                'type' => 'page_body',
                'sort_order' => 2,
                'settings' => [
                    'content' => '<p class="leading-relaxed text-muted-foreground">Add your page content here.</p>',
                ],
                'html_fields' => ['content'],
                'media_fields' => [],
                'extra_fields' => [],
                'attribute_schema' => null,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function migrateSettings(CmsPageSection $section): array
    {
        $settings = $section->settings ?? [];

        return match ($section->type) {
            'hero_banner' => HeroBannerContent::migrateSettings($settings),
            'our_approach' => OurApproachContent::migrateSettings($settings),
            'roofing_expertise' => RoofingExpertiseContent::migrateSettings($settings),
            'property_damage_restoration' => PropertyDamageContent::migrateSettings($settings),
            'why_san_souci' => WhySanSouciContent::migrateSettings($settings),
            'beyond_the_roof' => BeyondTheRoofContent::migrateSettings($settings),
            'selected_work' => SelectedWorkContent::migrateSettings($settings),
            'how_projects_work' => HowProjectsWorkContent::migrateSettings($settings),
            'about_hero' => AboutHeroContent::migrateSettings($settings),
            'about_intro' => AboutIntroContent::migrateSettings($settings),
            'about_values' => AboutValuesContent::migrateSettings($settings),
            'about_logo' => AboutLogoContent::migrateSettings($settings),
            'contact_intro' => ContactContent::migrateSettings($settings),
            'our_work_hero' => OurWorkHeroContent::migrateSettings($settings),
            'our_work_story' => OurWorkStoryContent::migrateSettings($settings),
            'our_work_gallery' => OurWorkGalleryContent::migrateSettings($settings),
            'roofing_hero' => RoofingHeroContent::migrateSettings($settings),
            'roofing_listings' => RoofingListingsContent::migrateSettings($settings),
            'roofing_projects' => RoofingProjectsContent::migrateSettings($settings),
            'roofing_faq' => RoofingFaqContent::migrateSettings($settings),
            'roofing_cta' => RoofingCtaContent::migrateSettings($settings),
            'restoration_hero' => RestorationHeroContent::migrateSettings($settings),
            'restoration_listings' => RestorationListingsContent::migrateSettings($settings),
            'restoration_cta' => RestorationCtaContent::migrateSettings($settings),
            default => $settings,
        };
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return list<string>
     */
    private function htmlFieldsFor(string $type, array $settings): array
    {
        $fields = [];
        foreach (['content', 'left_content', 'right_content', 'disclaimer', 'footer'] as $key) {
            if (array_key_exists($key, $settings)) {
                $fields[] = $key;
            }
        }

        if ($fields === [] && in_array($type, ['hero_banner', 'page_body', 'roofing_cta', 'restoration_cta', 'roofing_expertise'], true)) {
            $fields[] = 'content';
        }

        return $fields;
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return list<string>
     */
    private function mediaFieldsFor(string $type, array $settings): array
    {
        if ($type === 'our_approach') {
            return ['logo_path'];
        }

        $mediaTypes = [
            'hero_banner', 'about_hero', 'about_intro', 'about_logo', 'our_work_hero',
            'roofing_hero', 'restoration_hero', 'why_san_souci',
        ];

        if (in_array($type, $mediaTypes, true) || array_key_exists('media_path', $settings)) {
            return ['media_path'];
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return list<string>
     */
    private function extraFieldsFor(string $type, array $settings): array
    {
        $fields = [];
        if ($type === 'hero_banner') {
            $fields = ['template', 'media_type', 'title'];
        }

        return $fields;
    }
}
