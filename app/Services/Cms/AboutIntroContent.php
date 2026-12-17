<?php

namespace App\Services\Cms;

class AboutIntroContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="max-w-3xl">
<p class="eyebrow text-accent">Who we are</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Built on carpentry.</span></span>
<span class="line-mask"><span style="--d: 110ms">Focused on roofing.</span></span>
</h2>
</div>
<div class="mt-8 space-y-5 leading-relaxed text-muted-foreground">
<p>A division of San Souci Custom Carpentry &amp; Snow Removal Inc.</p>
<p>Our focus is roofing — from conventional asphalt shingle roofs to cedar shake, copper, and custom flashing. Our custom carpentry background also shapes our millwork, interior trim, and finish work. We take on remodeling, general contracting, kitchens and bathrooms, and exterior improvements, with painting included where the project needs it.</p>
<p>If you can dream it, let’s talk about how we can build it.</p>
<p>Whatever the project, the goal is the same: work done with purpose, communicated clearly and finished with attention.</p>
</div>
HTML;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'content' => self::originalContentHtml(),
            'media_path' => '/images/cedar-shake/cedar-shake-cupola-roof.webp',
            'media_alt' => 'New cedar shake roof with skylights beside a gray cupola tower',
            'media_w' => 1206,
            'media_h' => 557,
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
