<?php

namespace App\Services\Cms;

class RoofingHeroContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-ink-foreground/75">Roofing</p>
<h1 class="mt-5 text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl max-w-4xl">
<span class="line-mask"><span style="--d: 0ms">Roofing that brings</span></span>
<span class="line-mask"><span style="--d: 110ms">protection and character</span></span>
<span class="line-mask"><span style="--d: 220ms">to your property.</span></span>
</h1>
<p class="mt-7 max-w-xl text-base leading-relaxed text-ink-foreground/85 sm:text-lg">We handle conventional residential asphalt roofs as well as specialized cedar shake and copper roofing, with custom flashing fitted to your home.</p>
<div class="mt-9 flex flex-wrap gap-3">
<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
</div>
HTML;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'media_type' => 'image',
            'media_path' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
            'media_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
            'media_w' => 1206,
            'media_h' => 557,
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

        if (! filled($settings['media_path'] ?? null)) {
            $settings['media_path'] = $defaults['media_path'];
            $settings['media_alt'] = $defaults['media_alt'];
            $settings['media_w'] = $defaults['media_w'];
            $settings['media_h'] = $defaults['media_h'];
        } else {
            $settings['media_path'] = $media->normalizeUrl($settings['media_path']);
        }

        $settings['media_type'] = $settings['media_type'] ?? 'image';
        $settings['media_alt'] = $settings['media_alt'] ?? $defaults['media_alt'];
        $settings['media_w'] = $settings['media_w'] ?? $defaults['media_w'];
        $settings['media_h'] = $settings['media_h'] ?? $defaults['media_h'];

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        return $settings;
    }
}
