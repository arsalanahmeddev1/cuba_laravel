<?php

namespace App\Services\Cms\Attributes;

use Illuminate\Support\Str;

/**
 * Normalizes repeater payloads into ordered, schema-shaped arrays for JSON settings.
 */
final class AttributeNormalizer
{
    /**
     * @param  list<array<string, mixed>>|null  $items
     * @return list<array<string, mixed>>
     */
    public function normalize(?array $items, AttributeSchema $schema): array
    {
        $normalized = [];

        foreach (array_values($items ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $row = [
                'id' => filled($item['id'] ?? null)
                    ? (string) $item['id']
                    : (string) Str::ulid(),
            ];

            $hasValue = false;

            foreach ($schema->fields as $field) {
                $raw = $item[$field->name] ?? null;

                if ($field->type === 'checkbox') {
                    $value = filter_var($raw ?? false, FILTER_VALIDATE_BOOLEAN);
                    if ($value) {
                        $hasValue = true;
                    }
                    $row[$field->name] = $value;

                    continue;
                }

                $value = is_string($raw) ? trim($raw) : $raw;

                if ($field->type === 'number' && $value !== null && $value !== '') {
                    $value = is_numeric($value) ? $value + 0 : null;
                }

                if ($value !== null && $value !== '') {
                    $hasValue = true;
                }

                $row[$field->name] = $value === '' ? null : $value;
            }

            if (! $hasValue) {
                continue;
            }

            // Drop empty required fields rather than storing blank rows.
            $missingRequired = false;
            foreach ($schema->fields as $field) {
                if ($field->type === 'checkbox') {
                    continue;
                }
                if ($field->required && blank($row[$field->name] ?? null)) {
                    $missingRequired = true;
                    break;
                }
            }

            if ($missingRequired) {
                continue;
            }

            // Preserve image dimension meta used by the frontend MaskImage shell.
            foreach (['image_w', 'image_h', 'second_image_w', 'second_image_h'] as $meta) {
                if (isset($item[$meta]) && $item[$meta] !== '' && $item[$meta] !== null) {
                    $row[$meta] = is_numeric($item[$meta]) ? $item[$meta] + 0 : $item[$meta];
                }
            }

            $normalized[] = $row;
        }

        return $normalized;
    }

    /**
     * @param  list<array<string, mixed>>|null  $items
     * @return list<array<string, mixed>>
     */
    public function ensureDefaults(?array $items, AttributeSchema $schema, array $fallbackItems = []): array
    {
        $normalized = $this->normalize($items, $schema);

        if ($normalized !== []) {
            return $normalized;
        }

        return $this->normalize($fallbackItems, $schema);
    }
}
