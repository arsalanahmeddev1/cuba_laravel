<?php

namespace App\Services\Cms;

class PropertyDamageContent
{
    /**
     * Homepage Property Damage intro (service cards come from restoration listings featured items).
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="max-w-3xl">
<p class="eyebrow text-accent">Property damage &amp; restoration</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Roofing, Property Damage</span></span>
<span class="line-mask"><span style="--d: 110ms">&amp; Restoration Services</span></span>
</h2>
<p class="mt-6 max-w-2xl text-base leading-relaxed sm:text-lg text-muted-foreground">Tell us what happened to your property. We’ll discuss the damage, the work needed, and the next steps.</p>
</div>
HTML;
    }

    public static function originalDisclaimerHtml(): string
    {
        return <<<'HTML'
<p class="mt-10 max-w-2xl text-sm text-muted-foreground">Claim decisions are made by your insurer. We do not act as insurance adjusters or guarantee approval.</p>
HTML;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'content' => self::originalContentHtml(),
            'disclaimer' => self::originalDisclaimerHtml(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        $disclaimer = (string) ($settings['disclaimer'] ?? '');
        if ($disclaimer === '') {
            $settings['disclaimer'] = $defaults['disclaimer'];
        }

        // Drop legacy independent card attributes once restoration listings own the data.
        unset($settings['attributes']);

        return $settings;
    }
}
