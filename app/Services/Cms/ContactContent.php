<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class ContactContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-accent">Request an estimate</p>
<h1 class="mt-5 text-5xl leading-[1.03] sm:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Tell us about</span></span>
<span class="line-mask"><span style="--d: 110ms">your project.</span></span>
</h1>
<p class="mt-7 text-lg leading-relaxed text-muted-foreground">Let's talk about the next step. Share a few details below — there's no obligation, and we'll follow up using the contact method you prefer.</p>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalSteps(): array
    {
        return [
            [
                'id' => 'contact-step-1',
                'text' => 'Send us your project details',
            ],
            [
                'id' => 'contact-step-2',
                'text' => 'We get in touch to learn more',
            ],
            [
                'id' => 'contact-step-3',
                'text' => 'We arrange a visit and an estimate',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'content' => self::originalContentHtml(),
            'attributes' => self::originalSteps(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::contactSteps();
        $normalizer = new AttributeNormalizer;

        $content = (string) ($settings['content'] ?? '');
        if ($content === '' || ! str_contains($content, 'line-mask')) {
            $settings['content'] = $defaults['content'];
        }

        if (! array_key_exists('attributes', $settings) || ! is_array($settings['attributes']) || $settings['attributes'] === []) {
            $settings['attributes'] = $defaults['attributes'];
        } else {
            $settings['attributes'] = $normalizer->normalize($settings['attributes'], $schema);
        }

        return $settings;
    }
}
