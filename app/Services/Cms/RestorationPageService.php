<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class RestorationPageService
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
    public function page(): array
    {
        return [
            'hero' => $this->hero(),
            'listings' => $this->listings(),
            'cta' => $this->cta(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listings(): array
    {
        $section = $this->section('restoration', 'restoration-listings');
        if (! $section) {
            return [];
        }

        $settings = RestorationListingsContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        $items = [];
        foreach (array_values($settings['attributes'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $items[] = [
                'id' => (string) ($item['id'] ?? ''),
                'title' => (string) ($item['title'] ?? ''),
                'home_title' => (string) ($item['home_title'] ?? ''),
                'description' => (string) ($item['description'] ?? ''),
                'url' => (string) ($item['url'] ?? '/restoration'),
                'featured' => (bool) ($item['featured'] ?? false),
                'featured_order' => (int) ($item['featured_order'] ?? 0),
                'heading_lines' => $this->lines((string) ($item['heading_lines'] ?? '')),
                'body' => (string) ($item['body'] ?? ''),
                'points' => $this->lines((string) ($item['points'] ?? '')),
            ];
        }

        return $items;
    }

    /**
     * Featured restoration services for homepage Property Damage cards.
     * Sorted by featured_order (then listing order) to preserve homepage display order.
     *
     * @return list<array<string, mixed>>
     */
    public function featuredForHome(): array
    {
        $featured = array_values(array_filter(
            $this->listings(),
            fn (array $item) => ($item['featured'] ?? false) === true
        ));

        usort($featured, function (array $a, array $b): int {
            $ao = (int) ($a['featured_order'] ?? 0);
            $bo = (int) ($b['featured_order'] ?? 0);
            if ($ao === $bo) {
                return 0;
            }
            if ($ao === 0) {
                return 1;
            }
            if ($bo === 0) {
                return -1;
            }

            return $ao <=> $bo;
        });

        return array_values(array_map(fn (array $item) => [
            'id' => $item['id'],
            'title' => filled($item['home_title'] ?? null) ? $item['home_title'] : $item['title'],
            'description' => $item['description'],
            'url' => $item['url'] ?: '/restoration',
        ], $featured));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function hero(): ?array
    {
        $section = $this->section('restoration', 'restoration-hero');
        if (! $section) {
            return null;
        }

        $settings = RestorationHeroContent::migrateSettings($section->settings ?? []);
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
    public function cta(): ?array
    {
        $section = $this->section('restoration', 'restoration-cta');
        if (! $section) {
            return null;
        }

        $settings = RestorationCtaContent::migrateSettings($section->settings ?? []);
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
}
