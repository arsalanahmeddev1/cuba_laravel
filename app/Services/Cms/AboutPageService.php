<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class AboutPageService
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
            'intro' => $this->intro(),
            'values' => $this->values(),
            'logo' => $this->logo(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function hero(): ?array
    {
        $section = $this->section('about-hero');
        if (! $section) {
            return null;
        }

        $settings = AboutHeroContent::migrateSettings($section->settings ?? []);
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
     * @return array<string, mixed>|null
     */
    public function intro(): ?array
    {
        $section = $this->section('about-intro');
        if (! $section) {
            return null;
        }

        $settings = AboutIntroContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);

        return [
            'content' => $settings['content'] ?? '',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'media_alt' => (string) ($settings['media_alt'] ?? ''),
            'media_w' => (int) ($settings['media_w'] ?? 1206),
            'media_h' => (int) ($settings['media_h'] ?? 557),
        ];
    }

    /**
     * @return array{attributes: list<array{id: string, title: string, description: string}>}|null
     */
    public function values(): ?array
    {
        $section = $this->section('about-values');
        if (! $section) {
            return null;
        }

        $settings = AboutValuesContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);

        return [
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
    public function logo(): ?array
    {
        $section = $this->section('about-logo');
        if (! $section) {
            return null;
        }

        $settings = AboutLogoContent::migrateSettings($section->settings ?? []);
        $this->persistMigration($section, $settings);
        $media = app(PageMediaService::class);

        return [
            'content' => $settings['content'] ?? '',
            'media_path' => $media->normalizeUrl($settings['media_path'] ?? null),
            'media_alt' => (string) ($settings['media_alt'] ?? ''),
            'media_w' => (int) ($settings['media_w'] ?? 832),
            'media_h' => (int) ($settings['media_h'] ?? 551),
        ];
    }

    private function section(string $slug): ?CmsPageSection
    {
        $page = $this->contextPage ?? CmsPage::query()->active()->where('slug', 'about')->first();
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
