<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class OurWorkPageService
{
    private ?CmsPage $contextPage = null;

    public function using(?CmsPage $page): static
    {
        $clone = clone $this;
        $clone->contextPage = $page;

        return $clone;
    }

    /**
     * @return array<string, mixed>
     */
    public function page(?string $category = null): array
    {
        $category = $category ?: 'all';
        $filters = OurWorkGalleryContent::filterOptions();
        $validIds = array_column($filters, 'id');
        if (! in_array($category, $validIds, true)) {
            $category = 'all';
        }

        $photos = $this->galleryPhotos();
        $filtered = $this->filterPhotos($photos, $category);

        return [
            'hero' => $this->hero(),
            'filters' => $filters,
            'category' => $category,
            'photos' => $filtered,
            'stories' => $category === 'all' ? $this->stories() : [],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function hero(): ?array
    {
        $section = $this->section('our-work-hero');
        if (! $section) {
            return null;
        }

        $settings = OurWorkHeroContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);

        return [
            'template' => 'default',
            'media_type' => $settings['media_type'] ?? 'image',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'title' => null,
            'content' => $settings['content'] ?? '',
        ];
    }

    /**
     * @return list<array{src: string, alt: string, w: number, h: number, category: string}>
     */
    public function galleryPhotos(): array
    {
        $section = $this->section('our-work-gallery');
        if (! $section) {
            return [];
        }

        $settings = OurWorkGalleryContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);
        $photos = [];

        foreach (array_values($settings['attributes'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $src = $media->normalizeUrl($item['image'] ?? null);
            if (! filled($src)) {
                continue;
            }
            $photos[] = [
                'src' => $src,
                'alt' => (string) ($item['image_alt'] ?? ''),
                'w' => (int) ($item['image_w'] ?? 1200),
                'h' => (int) ($item['image_h'] ?? 800),
                'category' => (string) ($item['category'] ?? ''),
            ];
        }

        return $photos;
    }

    /**
     * @param  list<array{src: string, alt: string, w: int, h: int, category: string}>  $photos
     * @return list<array{src: string, alt: string, w: int, h: int, category: string}>
     */
    public function filterPhotos(array $photos, string $category): array
    {
        if ($category === 'all') {
            return $photos;
        }

        $roofing = ['cedar-shake', 'asphalt-roofing', 'copper-roofing'];
        if ($category === 'roofing') {
            return array_values(array_filter(
                $photos,
                fn (array $photo) => in_array($photo['category'], $roofing, true)
            ));
        }

        return array_values(array_filter(
            $photos,
            fn (array $photo) => $photo['category'] === $category
        ));
    }

    /**
     * @return list<array{content: string, photos: list<array{src: string, alt: string, w: int, h: int}>}>
     */
    public function stories(): array
    {
        $stories = [];

        foreach ([
            ['slug' => 'our-work-commercial', 'defaults' => OurWorkStoryContent::commercialDefaults()],
            ['slug' => 'our-work-barn', 'defaults' => OurWorkStoryContent::barnDefaults()],
        ] as $def) {
            $section = $this->section($def['slug']);
            if (! $section) {
                continue;
            }

            $settings = OurWorkStoryContent::migrateSettings($section->settings ?? [], $def['defaults']);
            $this->persistMigration($section, $settings);
            $media = app(PageMediaService::class);
            $photos = [];

            foreach (array_values($settings['attributes'] ?? []) as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $src = $media->normalizeUrl($item['image'] ?? null);
                if (! filled($src)) {
                    continue;
                }
                $photos[] = [
                    'src' => $src,
                    'alt' => (string) ($item['image_alt'] ?? ''),
                    'w' => (int) ($item['image_w'] ?? 1200),
                    'h' => (int) ($item['image_h'] ?? 800),
                ];
            }

            if (($settings['content'] ?? '') === '' && $photos === []) {
                continue;
            }

            $stories[] = [
                'content' => (string) ($settings['content'] ?? ''),
                'photos' => $photos,
            ];
        }

        return $stories;
    }

    private function section(string $slug): ?CmsPageSection
    {
        $page = $this->contextPage
            ?? CmsPage::query()->active()->where('slug', 'our-work')->first();
        if (! $page) {
            return null;
        }

        return CmsPageSection::query()
            ->where('cms_page_id', $page->id)
            ->where('slug', $slug)
            ->active()
            ->first();
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function persistMigration(CmsPageSection $section, array $settings): void
    {
        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }
    }
}
