<?php

namespace App\Services\Cms;

class AboutHeroContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-ink-foreground/60">About San Souci</p>
<h1 class="mt-6 max-w-4xl text-5xl leading-[1.02] sm:text-6xl md:text-7xl">
<span class="line-mask"><span style="--d: 0ms">Specialized roofing.</span></span>
<span class="line-mask"><span style="--d: 110ms">A custom carpentry foundation.</span></span>
</h1>
<p class="mt-8 max-w-xl text-base leading-relaxed text-ink-foreground/75 sm:text-lg">We bring specialized roofing together with high-end finish carpentry, millwork, remodeling, and general contracting.</p>
HTML;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'media_type' => 'image',
            'media_path' => '/images/remodeling/entry-portico-wood-door.webp',
            'media_alt' => 'Entry portico with stained wood ceiling and wood front door',
            'media_w' => 1144,
            'media_h' => 2000,
            'content' => self::originalContentHtml(),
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
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        if (! array_key_exists('media_path', $settings)) {
            $settings['media_path'] = $defaults['media_path'];
            $settings['media_alt'] = $defaults['media_alt'];
            $settings['media_w'] = $defaults['media_w'];
            $settings['media_h'] = $defaults['media_h'];
            $settings['media_type'] = 'image';
        } elseif (filled($settings['media_path'])) {
            $settings['media_path'] = $media->normalizeUrl($settings['media_path']);
            $settings['media_alt'] = $settings['media_alt'] ?? $defaults['media_alt'];
            $settings['media_w'] = $settings['media_w'] ?? $defaults['media_w'];
            $settings['media_h'] = $settings['media_h'] ?? $defaults['media_h'];
            $settings['media_type'] = $settings['media_type'] ?? 'image';
        } else {
            $settings['media_path'] = null;
        }

        return $settings;
    }
}
