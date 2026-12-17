<?php

namespace App\Services;

use App\Models\DashboardSetting;
use App\Services\Cms\PageMediaService;
use Illuminate\Foundation\Http\FormRequest;

class DashboardSettingsService
{
    private const DEFAULT_LOGO_LIGHT = '/assets/admin/images/logo/logo.png';

    private const DEFAULT_LOGO_DARK = '/assets/admin/images/logo/logo_dark.png';

    private const DEFAULT_FAVICON = '/assets/admin/images/favicon.png';

    public function __construct(
        private readonly PageMediaService $media,
    ) {}

    public function settings(): DashboardSetting
    {
        return DashboardSetting::current();
    }

    /**
     * @return array{logoLight: string, logoDark: string, favicon: string}
     */
    public function branding(): array
    {
        $settings = $this->settings();

        return [
            'logoLight' => $this->resolveUrl($settings->logo_light_path, self::DEFAULT_LOGO_LIGHT),
            'logoDark' => $this->resolveUrl($settings->logo_dark_path, self::DEFAULT_LOGO_DARK),
            'favicon' => $this->resolveUrl($settings->favicon_path, self::DEFAULT_FAVICON),
        ];
    }

    public function update(FormRequest $request): DashboardSetting
    {
        $settings = $this->settings();

        $settings->logo_light_path = $this->resolveMedia(
            $request,
            $settings->logo_light_path,
            'logo_light_file',
            'logo_light_path',
            'remove_logo_light',
            'dashboard',
            'logo-light',
        );

        $settings->logo_dark_path = $this->resolveMedia(
            $request,
            $settings->logo_dark_path,
            'logo_dark_file',
            'logo_dark_path',
            'remove_logo_dark',
            'dashboard',
            'logo-dark',
        );

        $settings->favicon_path = $this->resolveMedia(
            $request,
            $settings->favicon_path,
            'favicon_file',
            'favicon_path',
            'remove_favicon',
            'dashboard',
            'favicon',
        );

        $settings->save();

        return $settings;
    }

    private function resolveUrl(?string $path, string $fallback): string
    {
        $normalized = $this->media->normalizeUrl($path);
        if (filled($normalized)) {
            return $normalized;
        }

        if (filled($path) && str_starts_with($path, '/')) {
            return $path;
        }

        return $fallback;
    }

    private function resolveMedia(
        FormRequest $request,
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
