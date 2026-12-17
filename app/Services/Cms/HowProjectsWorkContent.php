<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class HowProjectsWorkContent
{
    /**
     * Section head from the homepage How projects work block.
     */
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<div class="max-w-3xl">
<p class="eyebrow text-ink-foreground/60">How projects work</p>
<h2 class="mt-5 text-4xl leading-[1.05] sm:text-5xl md:text-6xl">
<span class="line-mask"><span style="--d: 0ms">Thoughtful work.</span></span>
<span class="line-mask"><span style="--d: 110ms">Professional execution.</span></span>
</h2>
</div>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalSteps(): array
    {
        return [
            [
                'id' => 'how-projects-1',
                'title' => 'Conversation',
                'description' => 'You tell us about the property, the problem or the idea. We listen first.',
            ],
            [
                'id' => 'how-projects-2',
                'title' => 'Site visit & estimate',
                'description' => 'We look at the work in person and put together a clear estimate of scope.',
            ],
            [
                'id' => 'how-projects-3',
                'title' => 'Planning',
                'description' => 'Materials, schedule and details are agreed before work begins.',
            ],
            [
                'id' => 'how-projects-4',
                'title' => 'Craftsmanship',
                'description' => 'The work is carried out with care for your home and finished with attention.',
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
        $schema = SectionAttributeRegistry::howProjectsWork();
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
