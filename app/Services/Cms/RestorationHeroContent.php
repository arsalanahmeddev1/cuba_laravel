<?php

namespace App\Services\Cms;

class RestorationHeroContent
{
    /**
     * Text-only PageHero markup from Restoration.tsx / ServicePage (no background media).
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-ink-foreground/60">Water Damage &amp; Mold Services</p>
<h1 class="mt-6 max-w-4xl text-5xl leading-[1.02] sm:text-6xl md:text-7xl">
<span class="line-mask"><span style="--d: 0ms">Putting things right</span></span>
<span class="line-mask"><span style="--d: 110ms">after water damage.</span></span>
</h1>
<p class="mt-8 max-w-xl text-base leading-relaxed text-ink-foreground/75 sm:text-lg">When water gets in — through a roof, a wall or a plumbing failure — the repairs need to be done carefully. We help restore the affected areas and guide you through the next steps.</p>
<div class="mt-10 flex flex-wrap gap-3">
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
            'media_path' => null,
            'content' => self::originalContentHtml(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $media = app(PageMediaService::class);

        if (filled($settings['media_path'] ?? null)) {
            $settings['media_path'] = $media->normalizeUrl($settings['media_path']);
        } else {
            $settings['media_path'] = null;
        }

        $settings['media_type'] = $settings['media_type'] ?? 'image';

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = self::originalContentHtml();
        }

        return $settings;
    }
}
