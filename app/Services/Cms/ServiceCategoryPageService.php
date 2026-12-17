<?php

namespace App\Services\Cms;

use App\Models\ServiceCategory;

class ServiceCategoryPageService
{
    /**
     * @return list<array{to: string, label: string}>
     */
    public function navLinks(): array
    {
        return ServiceCategory::inNav()
            ->get()
            ->map(fn (ServiceCategory $category) => [
                'to' => '/'.$category->slug,
                'label' => (string) $category->name,
            ])
            ->all();
    }

    /**
     * Frontend payload for ServicePage when content_source is category.
     *
     * @return array<string, mixed>|null
     */
    public function page(string $slug): ?array
    {
        $category = ServiceCategory::query()->active()->where('slug', $slug)->first();

        if ($category && ! $category->usesCategoryContent()) {
            return null;
        }

        $settings = is_array($category?->settings) ? $category->settings : [];
        if ($settings === []) {
            $settings = ServiceCategoryContent::defaultsForSlug($slug) ?? [];
        }

        if ($settings === [] && ! $category) {
            return null;
        }

        $settings = ServiceCategoryContent::migrateSettings($settings);
        if ($category && $settings !== ($category->settings ?? [])) {
            $category->update(['settings' => $settings]);
        }

        $media = app(PageMediaService::class);

        $heroSrc = $media->normalizeUrl($settings['hero_image'] ?? null);
        $cmsHero = [
            'template' => 'default',
            'media_type' => 'image',
            'media_path' => $heroSrc,
            'content' => (string) ($settings['content'] ?? ''),
        ];

        $hero = null;
        if ($heroSrc) {
            $hero = [
                'src' => $heroSrc,
                'w' => (int) ($settings['hero_image_w'] ?? 1200),
                'h' => (int) ($settings['hero_image_h'] ?? 800),
                'alt' => (string) ($settings['hero_image_alt'] ?? ''),
            ];
        }

        $blocks = $this->blocksForCategory($category, $settings, $media);

        $related = [];
        foreach (array_values($settings['related'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $card = [
                'to' => (string) ($item['url'] ?? ''),
                't' => (string) ($item['title'] ?? ''),
            ];

            $photo = $this->photoFromFields($item, $media);
            if ($photo !== null) {
                $card['ph'] = $photo;
            }

            $related[] = $card;
        }

        $gallery = [];
        foreach (array_values($settings['gallery'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $photo = $this->photoFromFields($item, $media);
            if ($photo !== null) {
                $gallery[] = $photo;
            }
        }

        $galleryTitle = (string) ($settings['gallery_title'] ?? '');
        if ($galleryTitle === '' && $gallery !== []) {
            $galleryTitle = 'From our projects';
        }

        return [
            'metaTitle' => (string) ($category?->meta_title ?: ($settings['hero_eyebrow'] ?? '')),
            'metaDescription' => (string) ($category?->meta_description ?? ''),
            'eyebrow' => (string) ($settings['hero_eyebrow'] ?? ''),
            'lines' => $this->lines((string) ($settings['hero_lines'] ?? '')),
            'intro' => (string) ($settings['hero_intro'] ?? ''),
            'hero' => $hero,
            'cmsHero' => filled($cmsHero['content'] ?? null) ? $cmsHero : null,
            'blocks' => $blocks,
            'related' => $related,
            'gallery' => $gallery,
            'galleryTitle' => $galleryTitle,
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return list<array<string, mixed>>
     */
    private function blocksForCategory(?ServiceCategory $category, array $settings, PageMediaService $media): array
    {
        if ($category) {
            $services = $category->services()->active()->ordered()->get();
            if ($services->isNotEmpty()) {
                $blocks = [];
                foreach ($services as $service) {
                    $block = [
                        'title' => (string) $service->title,
                        'lines' => $this->lines((string) ($service->heading_lines ?? '')),
                        'text' => (string) ($service->description ?? ''),
                    ];

                    $points = $this->lines((string) ($service->points ?? ''));
                    if ($points !== []) {
                        $block['points'] = $points;
                    }

                    $src = $media->normalizeUrl($service->image_path);
                    if ($src) {
                        $block['photo'] = [
                            'src' => $src,
                            'w' => (int) ($service->image_w ?? 1200),
                            'h' => (int) ($service->image_h ?? 800),
                            'alt' => (string) ($service->image_alt ?? ''),
                        ];
                    }

                    $blocks[] = $block;
                }

                return $blocks;
            }
        }

        $blocks = [];
        foreach (array_values($settings['services'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $block = [
                'title' => (string) ($item['title'] ?? ''),
                'lines' => $this->lines((string) ($item['heading_lines'] ?? '')),
                'text' => (string) ($item['text'] ?? ''),
            ];

            $pointsText = $item['points'] ?? null;
            if (is_string($pointsText) && $pointsText !== '') {
                $points = $this->lines($pointsText);
                if ($points !== []) {
                    $block['points'] = $points;
                }
            }

            $photo = $this->photoFromFields($item, $media);
            if ($photo !== null) {
                $block['photo'] = $photo;
            }

            $blocks[] = $block;
        }

        return $blocks;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{src: string, w: int, h: int, alt: string}|null
     */
    private function photoFromFields(array $item, PageMediaService $media): ?array
    {
        $src = $media->normalizeUrl($item['image'] ?? null);
        if (! $src) {
            return null;
        }

        return [
            'src' => $src,
            'w' => (int) ($item['image_w'] ?? 1200),
            'h' => (int) ($item['image_h'] ?? 800),
            'alt' => (string) ($item['image_alt'] ?? ''),
        ];
    }

    /**
     * @return list<string>
     */
    private function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }
}