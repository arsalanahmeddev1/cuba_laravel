<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;

class ContactPageService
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
            'intro' => $this->intro(),
        ];
    }

    /**
     * @return array{content: string, steps: list<array{id: string, text: string}>}|null
     */
    public function intro(): ?array
    {
        $section = $this->section('contact-intro');
        if (! $section) {
            return null;
        }

        $settings = ContactContent::migrateSettings($section->settings ?? []);
        if ($settings !== ($section->settings ?? [])) {
            $section->settings = $settings;
            $section->save();
        }

        return [
            'content' => (string) ($settings['content'] ?? ''),
            'steps' => array_values(array_map(
                fn (array $item) => [
                    'id' => (string) ($item['id'] ?? ''),
                    'text' => (string) ($item['text'] ?? ''),
                ],
                is_array($settings['attributes'] ?? null) ? $settings['attributes'] : []
            )),
        ];
    }

    private function section(string $slug): ?CmsPageSection
    {
        $page = $this->contextPage ?? CmsPage::query()->active()->where('slug', 'contact')->first();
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
