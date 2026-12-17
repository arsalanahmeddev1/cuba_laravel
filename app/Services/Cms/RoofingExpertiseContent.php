<?php

namespace App\Services\Cms;

class RoofingExpertiseContent
{
    /**
     * Homepage Roofing Expertise intro + CTA (listings come from roofing page items).
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
<div class="max-w-3xl">
<p class="eyebrow text-ink-foreground/60">Roofing expertise</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Roofing for</span></span>
<span class="line-mask"><span style="--d: 110ms">every kind of home.</span></span>
</h2>
<p class="mt-6 max-w-2xl text-base leading-relaxed sm:text-lg text-ink-foreground/75">From everyday asphalt shingle roofs to cedar shake and copper details, we help you find the right approach for your property.</p>
</div>
<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground" href="/roofing">Explore roofing<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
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
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = self::originalContentHtml();
        }

        return $settings;
    }
}
