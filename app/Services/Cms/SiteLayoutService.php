<?php

namespace App\Services\Cms;

use App\Models\SiteLayout;
use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\AttributeSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteLayoutService
{
    public function __construct(
        private readonly PageMediaService $media,
        private readonly AttributeNormalizer $normalizer,
    ) {}

    public function settings(): SiteLayout
    {
        return SiteLayout::current();
    }

    public function menuSchema(string $location): AttributeSchema
    {
        $isHeader = $location === 'header';

        return AttributeSchema::fromArray([
            'key' => 'items',
            'label' => $isHeader ? 'Header menu' : 'Footer menu',
            'item_label' => 'Link',
            'fields' => [
                [
                    'name' => 'title',
                    'type' => 'text',
                    'label' => 'Label',
                    'required' => true,
                    'max' => 120,
                ],
                [
                    'name' => 'url',
                    'type' => 'url',
                    'label' => 'URL',
                    'required' => true,
                    'max' => 500,
                    'placeholder' => $isHeader ? '/about or #services' : '/roofing',
                ],
            ],
        ]);
    }

    /**
     * Shared Inertia payload for Header / Footer / favicon.
     *
     * @return array<string, mixed>
     */
    public function shared(): array
    {
        $layout = $this->settings();
        $defaults = SiteLayout::defaults();

        return [
            'siteName' => $layout->site_name ?: $defaults['site_name'],
            'headerLogo' => $this->media->normalizeUrl($layout->header_logo_path) ?: $defaults['header_logo_path'],
            'favicon' => $this->media->normalizeUrl($layout->favicon_path) ?: $defaults['favicon_path'],
            'headerButtonLabel' => $layout->header_button_label ?: $defaults['header_button_label'],
            'headerButtonUrl' => $layout->header_button_url ?: $defaults['header_button_url'],
            'footerLogo' => $this->media->normalizeUrl($layout->footer_logo_path),
            'footerParagraph' => $layout->footer_paragraph ?: $defaults['footer_paragraph'],
            'footerParentLine' => $layout->footer_parent_line ?: $defaults['footer_parent_line'],
            'footerContactText' => $layout->footer_contact_text ?: $defaults['footer_contact_text'],
            'footerButtonLabel' => $layout->footer_button_label ?: $defaults['footer_button_label'],
            'footerButtonUrl' => $layout->footer_button_url ?: $defaults['footer_button_url'],
            'headerMenu' => $this->mapMenu($layout->header_menu ?: $defaults['header_menu']),
            'footerMenu' => $this->mapMenu($layout->footer_menu ?: $defaults['footer_menu']),
        ];
    }

    public function faviconUrl(): string
    {
        $layout = $this->settings();
        $defaults = SiteLayout::defaults();

        return $this->media->normalizeUrl($layout->favicon_path) ?: (string) $defaults['favicon_path'];
    }

    /**
     * @param  list<array<string, mixed>>|null  $items
     * @return list<array{to: string, label: string}>
     */
    private function mapMenu(?array $items): array
    {
        $mapped = [];

        foreach ($items ?? [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = trim((string) ($item['title'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));
            if ($label === '' || $url === '') {
                continue;
            }

            $mapped[] = [
                'to' => $url,
                'label' => $label,
            ];
        }

        return $mapped;
    }

    public function updateHeader(FormRequest $request): SiteLayout
    {
        $layout = $this->settings();
        $validated = $request->validated();

        $layout->site_name = $validated['site_name'] ?? $layout->site_name;
        $layout->header_button_label = $validated['header_button_label'] ?? null;
        $layout->header_button_url = $validated['header_button_url'] ?? null;

        $layout->header_logo_path = $this->resolveMedia(
            $request,
            $layout->header_logo_path,
            'header_logo_file',
            'header_logo_path',
            'remove_header_logo',
            'layouts',
            'header-logo',
        );

        $layout->favicon_path = $this->resolveMedia(
            $request,
            $layout->favicon_path,
            'favicon_file',
            'favicon_path',
            'remove_favicon',
            'layouts',
            'favicon',
        );

        $layout->save();

        return $layout;
    }

    public function updateFooter(FormRequest $request): SiteLayout
    {
        $layout = $this->settings();
        $validated = $request->validated();

        $layout->footer_paragraph = $validated['footer_paragraph'] ?? null;
        $layout->footer_parent_line = $validated['footer_parent_line'] ?? null;
        $layout->footer_contact_text = $validated['footer_contact_text'] ?? null;
        $layout->footer_button_label = $validated['footer_button_label'] ?? null;
        $layout->footer_button_url = $validated['footer_button_url'] ?? null;

        $layout->footer_logo_path = $this->resolveMedia(
            $request,
            $layout->footer_logo_path,
            'footer_logo_file',
            'footer_logo_path',
            'remove_footer_logo',
            'layouts',
            'footer-logo',
        );

        $layout->save();

        return $layout;
    }

    public function updateMenu(string $location, Request $request): SiteLayout
    {
        $layout = $this->settings();
        $schema = $this->menuSchema($location);
        $items = $this->normalizer->normalize($request->input('items'), $schema);

        if ($location === 'header') {
            $layout->header_menu = $items;
        } else {
            $layout->footer_menu = $items;
        }

        $layout->save();

        return $layout;
    }

    private function resolveMedia(
        Request $request,
        ?string $current,
        string $fileField,
        string $pathField,
        string $removeField,
        string $pageSlug,
        string $sectionSlug,
    ): ?string {
        if ($request->boolean($removeField)) {
            $this->media->delete($current);

            return null;
        }

        if ($request->hasFile($fileField)) {
            $this->media->delete($current);

            return $this->media->store($request->file($fileField), $pageSlug, $sectionSlug);
        }

        $path = $request->input($pathField);
        if (is_string($path) && $path !== '') {
            return $this->media->normalizeUrl($path) ?? $path;
        }

        return $current;
    }
}
