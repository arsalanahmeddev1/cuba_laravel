<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class HomePageService
{
    private ?CmsPage $contextPage = null;

    public function using(?CmsPage $page): static
    {
        $clone = clone $this;
        $clone->contextPage = $page;

        return $clone;
    }

    public function homePage(): ?CmsPage
    {
        return CmsPage::query()
            ->active()
            ->where('slug', 'home')
            ->first();
    }

    private function resolvePage(): ?CmsPage
    {
        return $this->contextPage ?? $this->homePage();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function heroBanner(): ?array
    {
        $section = $this->activeSection('hero-banner');

        if (! $section) {
            return null;
        }

        $settings = HeroBannerContent::migrateSettings($section->settings ?? []);

        // Persist one-time structural migration (buttons → HTML, line-mask heading).
        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'template' => $settings['template'] ?? 'home',
            'media_type' => $settings['media_type'] ?? 'image',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'title' => $settings['title'] ?? null,
            'content' => $settings['content'] ?? '',
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function ourApproach(): ?array
    {
        $section = $this->activeSection('our-approach');

        if (! $section) {
            return null;
        }

        $settings = OurApproachContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'logo_path' => $media->normalizeUrl($settings['logo_path'] ?? null),
            'logo_alt' => $settings['logo_alt'] ?? 'San Souci Roofing & General Contracting',
            'left_content' => $settings['left_content'] ?? '',
            'right_content' => $settings['right_content'] ?? '',
            'attributes' => array_values(array_map(
                fn (array $item) => [
                    'id' => $item['id'] ?? null,
                    'text' => (string) ($item['text'] ?? ''),
                ],
                is_array($settings['attributes'] ?? null) ? $settings['attributes'] : []
            )),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function propertyDamage(): ?array
    {
        $section = $this->activeSection('property-damage-restoration');

        if (! $section) {
            return null;
        }

        $settings = PropertyDamageContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        return [
            'content' => $settings['content'] ?? '',
            'disclaimer' => $settings['disclaimer'] ?? '',
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function whySanSouci(): ?array
    {
        $section = $this->activeSection('why-san-souci');

        if (! $section) {
            return null;
        }

        $settings = WhySanSouciContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'content' => $settings['content'] ?? '',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'media_alt' => (string) ($settings['media_alt'] ?? ''),
            'media_w' => (int) ($settings['media_w'] ?? 1206),
            'media_h' => (int) ($settings['media_h'] ?? 830),
            'attributes' => array_values(array_map(
                fn (array $item) => [
                    'id' => (string) ($item['id'] ?? ''),
                    'title' => (string) ($item['title'] ?? ''),
                    'description' => (string) ($item['description'] ?? ''),
                ],
                is_array($settings['attributes'] ?? null) ? $settings['attributes'] : []
            )),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function beyondTheRoof(): ?array
    {
        $section = $this->activeSection('beyond-the-roof');

        if (! $section) {
            return null;
        }

        $settings = BeyondTheRoofContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'content' => $settings['content'] ?? '',
            'also_links' => is_array($settings['also_links'] ?? null) ? $settings['also_links'] : [],
            'attributes' => BeyondTheRoofContent::featuredCategoryCards($media),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function selectedWork(): ?array
    {
        $section = $this->activeSection('selected-work');

        if (! $section) {
            return null;
        }

        $settings = SelectedWorkContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'content' => $settings['content'] ?? '',
            'footer' => $settings['footer'] ?? '',
            'attributes' => array_values(array_map(
                function (array $item) use ($media) {
                    return [
                        'id' => (string) ($item['id'] ?? ''),
                        'image' => $media->normalizeUrl($item['image'] ?? null),
                        'image_alt' => (string) ($item['image_alt'] ?? ''),
                        'image_w' => (int) ($item['image_w'] ?? 1200),
                        'image_h' => (int) ($item['image_h'] ?? 800),
                    ];
                },
                is_array($settings['attributes'] ?? null) ? $settings['attributes'] : []
            )),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function howProjectsWork(): ?array
    {
        $section = $this->activeSection('how-projects-work');

        if (! $section) {
            return null;
        }

        $settings = HowProjectsWorkContent::migrateSettings($section->settings ?? []);

        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        return [
            'content' => $settings['content'] ?? '',
            'attributes' => array_values(array_map(
                fn (array $item) => [
                    'id' => (string) ($item['id'] ?? ''),
                    'title' => (string) ($item['title'] ?? ''),
                    'description' => (string) ($item['description'] ?? ''),
                ],
                is_array($settings['attributes'] ?? null) ? $settings['attributes'] : []
            )),
        ];
    }

    private function activeSection(string $slug): ?CmsPageSection
    {
        $page = $this->resolvePage();

        if (! $page) {
            return null;
        }

        return CmsPageSection::query()
            ->where('cms_page_id', $page->id)
            ->where('slug', $slug)
            ->active()
            ->first();
    }
}
