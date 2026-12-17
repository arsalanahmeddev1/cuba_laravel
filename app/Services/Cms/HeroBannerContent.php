<?php

namespace App\Services\Cms;

class HeroBannerContent
{
    /**
     * Exact foreground markup matching the original static Home PageHero.
     */
    public static function originalHomeHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-ink-foreground/75">San Souci Roofing &amp; General Contracting</p>
<h1 class="mt-5 text-[2.6rem] leading-[1.03] sm:text-6xl md:text-7xl max-w-full">
<span class="line-mask"><span>Roofing Built on Craftsmanship.</span></span>
<span class="line-mask"><span>General Contracting Built on Trust.</span></span>
</h1>
<p class="mt-7 max-w-xl text-base leading-relaxed text-ink-foreground/85 sm:text-lg">We bring specialized roofing and exterior home improvements together with remodeling, new construction, and custom carpentry.</p>
<div class="mt-9 flex flex-wrap gap-3">
<a class="group inline-flex items-center gap-3 bg-background px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-foreground transition-colors duration-300 hover:bg-accent hover:text-accent-foreground" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
<a class="inline-flex items-center gap-2 border border-ink-foreground/40 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors hover:bg-ink-foreground hover:text-ink" href="/our-work">Explore Our Work</a>
</div>
HTML;
    }

    /**
     * Upgrade legacy CMS hero payloads to the original markup shape.
     * Does not overwrite content that already has the correct structure + CTAs.
     *
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $content = (string) ($settings['content'] ?? '');
        $hasCtaMarkup = str_contains($content, 'tracking-[0.2em]') || str_contains($content, 'Request an Estimate');
        $hasLineMask = str_contains($content, 'line-mask');

        if (! $hasLineMask) {
            // Design regression / legacy editor HTML — restore original structure.
            // Prefer button labels/URLs already saved in settings when present.
            $settings['content'] = self::buildFromParts($settings);
        } elseif (! $hasCtaMarkup) {
            $settings['content'] = self::appendButtonsFromSettings($content, $settings['buttons'] ?? []);
        }

        $settings['buttons'] = [];
        $settings['eyebrow'] = null;
        $settings['heading'] = null;
        $settings['paragraph'] = null;
        $settings['template'] = $settings['template'] ?? 'home';
        $settings['media_type'] = $settings['media_type'] ?? 'image';
        $settings['media_path'] = $settings['media_path'] ?? '/images/construction/barn-lake-home-hero.webp';

        return $settings;
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private static function buildFromParts(array $settings): string
    {
        $buttons = $settings['buttons'] ?? [];
        $hasCustomButtons = collect($buttons)->contains(
            fn ($button) => filled($button['label'] ?? null) && filled($button['url'] ?? null)
        );

        if (! $hasCustomButtons) {
            return self::originalHomeHtml();
        }

        $base = self::originalHomeHtml();
        $base = preg_replace('/<div class="mt-9 flex flex-wrap gap-3">.*?<\/div>/s', '', $base) ?? $base;

        return rtrim($base)."\n".self::buttonsHtml($buttons);
    }

    /**
     * @param  list<array{label?: string, url?: string}>  $buttons
     */
    private static function appendButtonsFromSettings(string $content, array $buttons): string
    {
        $block = self::buttonsHtml($buttons);
        if ($block === '') {
            if (preg_match('/<div class="mt-9 flex flex-wrap gap-3">.*?<\/div>/s', self::originalHomeHtml(), $match)) {
                return rtrim($content)."\n".$match[0];
            }

            return $content;
        }

        return rtrim($content)."\n".$block;
    }

    /**
     * @param  list<array{label?: string, url?: string}>  $buttons
     */
    private static function buttonsHtml(array $buttons): string
    {
        $links = '';
        foreach (array_values($buttons) as $index => $button) {
            $label = trim((string) ($button['label'] ?? ''));
            $url = trim((string) ($button['url'] ?? ''));
            if ($label === '' || $url === '') {
                continue;
            }

            if ($index === 0) {
                $links .= '<a class="group inline-flex items-center gap-3 bg-background px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-foreground transition-colors duration-300 hover:bg-accent hover:text-accent-foreground" href="'
                    .e($url).'">'.e($label)
                    .'<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>';
            } else {
                $links .= '<a class="inline-flex items-center gap-2 border border-ink-foreground/40 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors hover:bg-ink-foreground hover:text-ink" href="'
                    .e($url).'">'.e($label).'</a>';
            }
        }

        return $links === '' ? '' : '<div class="mt-9 flex flex-wrap gap-3">'.$links.'</div>';
    }
}
