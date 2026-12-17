<?php

namespace App\Services\Cms;

class AboutLogoContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="mt-6 text-sm text-muted-foreground">A division of San Souci Custom Carpentry &amp; Snow Removal Inc.</p>
HTML;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'content' => self::originalContentHtml(),
            'media_path' => '/logo/san-souci-logo.png',
            'media_alt' => 'San Souci Roofing & General Contracting logo',
            'media_w' => 832,
            'media_h' => 551,
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $media = app(PageMediaService::class);

        $content = (string) ($settings['content'] ?? '');
        if ($content === '') {
            $settings['content'] = $defaults['content'];
        }

        if (! array_key_exists('media_path', $settings)) {
            $settings['media_path'] = $defaults['media_path'];
            $settings['media_alt'] = $defaults['media_alt'];
            $settings['media_w'] = $defaults['media_w'];
            $settings['media_h'] = $defaults['media_h'];
        } elseif (filled($settings['media_path'])) {
            $settings['media_path'] = $media->normalizeUrl($settings['media_path']);
            $settings['media_alt'] = $settings['media_alt'] ?? $defaults['media_alt'];
            $settings['media_w'] = $settings['media_w'] ?? $defaults['media_w'];
            $settings['media_h'] = $settings['media_h'] ?? $defaults['media_h'];
        } else {
            $settings['media_path'] = null;
        }

        return $settings;
    }
}
