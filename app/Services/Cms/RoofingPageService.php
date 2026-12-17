<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class RoofingPageService
{
    private ?CmsPage $contextPage = null;

    public function using(?CmsPage $page): static
    {
        $clone = clone $this;
        $clone->contextPage = $page;

        return $clone;
    }

    /**
     * Full payload for the Roofing Services Inertia page.
     *
     * @return array<string, mixed>
     */
    public function page(): array
    {
        return [
            'hero' => $this->hero(),
            'roofingListings' => $this->listings(),
            'projects' => $this->projects(),
            'faq' => $this->faq(),
            'cta' => $this->cta(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listings(): array
    {
        $section = $this->section('roofing', 'roofing-listings');
        if (! $section) {
            return [];
        }

        $settings = RoofingListingsContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        $media = app(PageMediaService::class);
        $items = [];

        foreach (array_values($settings['attributes'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $items[] = [
                'id' => (string) ($item['id'] ?? ''),
                'title' => (string) ($item['title'] ?? ''),
                'description' => (string) ($item['description'] ?? ''),
                'image' => $media->normalizeUrl($item['image'] ?? null),
                'image_alt' => (string) ($item['image_alt'] ?? ''),
                'image_w' => (int) ($item['image_w'] ?? 1200),
                'image_h' => (int) ($item['image_h'] ?? 800),
                'url' => (string) ($item['url'] ?? '/roofing'),
                'featured' => (bool) ($item['featured'] ?? false),
                'heading_lines' => $this->lines((string) ($item['heading_lines'] ?? '')),
                'body' => $this->paragraphs((string) ($item['body'] ?? '')),
                'points' => $this->lines((string) ($item['points'] ?? '')),
                'short' => (string) ($item['short'] ?? ''),
                'second_image' => $media->normalizeUrl($item['second_image'] ?? null),
                'second_image_alt' => (string) ($item['second_image_alt'] ?? ''),
                'second_image_w' => (int) ($item['second_image_w'] ?? 1200),
                'second_image_h' => (int) ($item['second_image_h'] ?? 800),
            ];
        }

        return $items;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function featuredForHome(): array
    {
        return array_values(array_filter(
            $this->listings(),
            fn (array $item) => ($item['featured'] ?? false) === true
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function expertiseIntro(): ?array
    {
        $section = $this->section('home', 'roofing-expertise');
        if (! $section) {
            return null;
        }

        $settings = RoofingExpertiseContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        return [
            'content' => (string) ($settings['content'] ?? ''),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function hero(): ?array
    {
        $section = $this->section('roofing', 'roofing-hero');
        if (! $section) {
            return null;
        }

        $settings = RoofingHeroContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);

        return [
            'template' => 'default',
            'media_type' => $settings['media_type'] ?? 'image',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'title' => null,
            'content' => (string) ($settings['content'] ?? ''),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function projects(): ?array
    {
        $section = $this->section('roofing', 'roofing-projects');
        if (! $section) {
            return null;
        }

        $settings = RoofingProjectsContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);

        $photos = [];
        foreach (array_values($settings['attributes'] ?? []) as $item) {
            if (! is_array($item) || ! filled($item['image'] ?? null)) {
                continue;
            }
            $photos[] = [
                'src' => $media->normalizeUrl($item['image'] ?? null),
                'alt' => (string) ($item['image_alt'] ?? ''),
                'w' => (int) ($item['image_w'] ?? 1200),
                'h' => (int) ($item['image_h'] ?? 800),
                'category' => 'roofing',
                'original' => '',
            ];
        }

        return [
            'content' => (string) ($settings['content'] ?? ''),
            'photos' => $photos,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function faq(): ?array
    {
        $section = $this->section('roofing', 'roofing-faq');
        if (! $section) {
            return null;
        }

        $settings = RoofingFaqContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        $items = [];
        foreach (array_values($settings['attributes'] ?? []) as $item) {
            if (! is_array($item) || ! filled($item['question'] ?? null)) {
                continue;
            }
            $items[] = [
                'id' => (string) ($item['id'] ?? ''),
                'question' => (string) ($item['question'] ?? ''),
                'answer' => (string) ($item['answer'] ?? ''),
            ];
        }

        return [
            'content' => (string) ($settings['content'] ?? ''),
            'items' => $items,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function cta(): ?array
    {
        $section = $this->section('roofing', 'roofing-cta');
        if (! $section) {
            return null;
        }

        $settings = RoofingCtaContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        return [
            'content' => (string) ($settings['content'] ?? ''),
        ];
    }

    private function section(string $pageSlug, string $sectionSlug): ?CmsPageSection
    {
        $page = $this->contextPage
            ?? CmsPage::query()->active()->where('slug', $pageSlug)->first();
        if (! $page) {
            return null;
        }

        return CmsPageSection::query()
            ->where('cms_page_id', $page->id)
            ->where('slug', $sectionSlug)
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

    /**
     * @return list<string>
     */
    private function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }

    /**
     * @return list<string>
     */
    private function paragraphs(string $text): array
    {
        $parts = preg_split("/\n\s*\n/", trim($text)) ?: [];

        return array_values(array_filter(array_map('trim', $parts)));
    }
}
