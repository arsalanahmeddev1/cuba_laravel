<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;

class RoofingFaqContent
{
    public static function originalContentHtml(): string
    {
        return <<<'HTML'
<p class="eyebrow text-accent">Questions</p>
<h2 class="mt-5 text-4xl sm:text-5xl">
<span class="line-mask"><span style="--d: 0ms">Roofing, explained simply.</span></span>
</h2>
HTML;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function originalFaqs(): array
    {
        return [
            [
                'id' => 'roofing-faq-1',
                'question' => 'How do I choose between cedar, asphalt and copper?',
                'answer' => 'It depends on your home\'s architecture, the look you want, your budget and how you plan to maintain the roof. We\'ll walk through the options with you during the estimate.',
            ],
            [
                'id' => 'roofing-faq-2',
                'question' => 'Do you repair roofs as well as replace them?',
                'answer' => 'Yes — tell us what you\'re seeing in the estimate form, and we\'ll talk through whether a repair or replacement makes more sense.',
            ],
            [
                'id' => 'roofing-faq-3',
                'question' => 'Can you add copper details to an asphalt or cedar roof?',
                'answer' => 'Often, yes. Copper flashing, chimney details and accent roofs are commonly combined with other roofing materials.',
            ],
            [
                'id' => 'roofing-faq-4',
                'question' => 'What happens after I request an estimate?',
                'answer' => 'We\'ll contact you using your preferred method to learn more and arrange a time to see the property.',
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
            'attributes' => self::originalFaqs(),
        ];
    }

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    public static function migrateSettings(array $settings): array
    {
        $defaults = self::defaultSettings();
        $schema = SectionAttributeRegistry::roofingFaq();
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
