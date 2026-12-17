<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class DefaultPageService
{
    /**
     * Seed hero + body sections for a Default-template page.
     */
    public function seedSections(CmsPage $page): void
    {
        $title = e($page->title);

        $page->sections()->firstOrCreate(
            ['slug' => 'hero-banner'],
            [
                'name' => 'Hero Banner',
                'type' => 'hero_banner',
                'sort_order' => 1,
                'status' => 'active',
                'settings' => [
                    'template' => 'default',
                    'media_type' => 'image',
                    'media_path' => '/images/construction/barn-lake-home-hero.webp',
                    'title' => $page->title,
                    'content' => '<p class="eyebrow text-ink-foreground/70">Page</p>'
                        .'<h1 class="mt-4 max-w-4xl text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl">'.$title.'</h1>',
                    'eyebrow' => null,
                    'heading' => null,
                    'paragraph' => null,
                    'buttons' => [],
                ],
            ]
        );

        $page->sections()->firstOrCreate(
            ['slug' => 'page-body'],
            [
                'name' => 'Page Content',
                'type' => 'page_body',
                'sort_order' => 2,
                'status' => 'active',
                'settings' => [
                    'content' => '<p class="leading-relaxed text-muted-foreground">Add your page content here.</p>',
                ],
            ]
        );
    }

    /**
     * @return array{title: string, slug: string, metaTitle: ?string, metaDescription: ?string, hero: ?array<string, mixed>, body: ?array{content: string}}|null
     */
    public function page(string $slug): ?array
    {
        $page = CmsPage::query()
            ->active()
            ->where('slug', $slug)
            ->whereIn('template', ['default', 'blank', 'privacy', 'service-category'])
            ->first();

        if (! $page) {
            return null;
        }

        return [
            'title' => $page->title,
            'slug' => $page->slug,
            'metaTitle' => $page->meta_title,
            'metaDescription' => $page->meta_description,
            'hero' => $this->hero($page),
            'body' => $this->body($page),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function hero(CmsPage $page): ?array
    {
        $section = $this->activeSection($page, 'hero-banner');
        if (! $section) {
            return null;
        }

        $settings = HeroBannerContent::migrateSettings($section->settings ?? []);
        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        $media = app(PageMediaService::class);

        return [
            'template' => $settings['template'] ?? 'default',
            'media_type' => $settings['media_type'] ?? 'image',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'title' => $settings['title'] ?? $page->title,
            'content' => $settings['content'] ?? '',
        ];
    }

    /**
     * @return array{content: string}|null
     */
    private function body(CmsPage $page): ?array
    {
        $section = $this->activeSection($page, 'page-body');
        if (! $section) {
            return null;
        }

        return [
            'content' => (string) ($section->settings['content'] ?? ''),
        ];
    }

    private function activeSection(CmsPage $page, string $slug): ?CmsPageSection
    {
        return $page->sections()
            ->active()
            ->where('slug', $slug)
            ->first();
    }
}
