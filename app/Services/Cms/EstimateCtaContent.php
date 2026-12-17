<?php

namespace App\Services\Cms;

class EstimateCtaContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="grid max-w-7xl items-end gap-10 md:grid-cols-[1.5fr_1fr]">
<div>
<p class="eyebrow text-accent">Request an estimate</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl">
<span class="line-mask"><span style="--d: 0ms">Tell us about your project.</span></span>
<span class="line-mask"><span style="--d: 110ms">Let's talk about the next step.</span></span>
</h2>
</div>
<div>
<p class="text-base leading-relaxed text-secondary-foreground/80">Share a few details about your property and what you have in mind. We'll follow up to discuss the work and arrange an estimate.</p>
<div class="mt-8">
<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-primary text-primary-foreground hover:bg-accent" href="/contact">Request an Estimate<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>
</div>
</div>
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
            'eyebrow' => 'Request an estimate',
            'title_lines' => "Tell us about your project.\nLet's talk about the next step.",
            'text' => "Share a few details about your property and what you have in mind. We'll follow up to discuss the work and arrange an estimate.",
            'button_label' => 'Request an Estimate',
            'button_url' => '/contact',
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();

        foreach (['eyebrow', 'title_lines', 'text', 'button_label', 'button_url'] as $key) {
            if (! filled($settings[$key] ?? null)) {
                $settings[$key] = $defaults[$key];
            }
        }

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = self::originalContentHtml();
        }

        return $settings;
    }

    /**
     * Structured payload for the shared React CtaBand.
     *
     * @param  array<string, mixed>  $settings
     * @return array{eyebrow: string, title: list<string>, text: string, buttonLabel: string, buttonUrl: string, content: string|null}
     */
    public static function toFrontend(array $settings): array
    {
        $settings = self::migrateSettings($settings);
        $lines = preg_split('/\r\n|\r|\n/', (string) $settings['title_lines']) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));

        return [
            'eyebrow' => (string) $settings['eyebrow'],
            'title' => $lines !== [] ? $lines : ['Tell us about your project.', "Let's talk about the next step."],
            'text' => (string) $settings['text'],
            'buttonLabel' => (string) $settings['button_label'],
            'buttonUrl' => (string) $settings['button_url'],
            'content' => filled($settings['content'] ?? null) ? (string) $settings['content'] : null,
        ];
    }
}
