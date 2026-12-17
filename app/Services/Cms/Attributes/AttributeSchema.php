<?php

namespace App\Services\Cms\Attributes;

use Illuminate\Validation\Rule;

/**
 * Schema for a repeatable attributes group on a CMS section.
 */
final class AttributeSchema
{
    /**
     * @param  list<AttributeFieldDefinition>  $fields
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $itemLabel,
        public readonly array $fields,
        public readonly string $help = '',
    ) {}

    /**
     * @param  array{key: string, label: string, item_label?: string, help?: string, fields: list<array{name: string, type: string, label: string, required?: bool, max?: int, accept?: string, placeholder?: string}>}  $config
     */
    public static function fromArray(array $config): self
    {
        $fields = array_map(
            fn (array $field) => AttributeFieldDefinition::fromArray($field),
            $config['fields'] ?? []
        );

        return new self(
            key: $config['key'],
            label: $config['label'],
            itemLabel: $config['item_label'] ?? 'Item',
            fields: $fields,
            help: $config['help'] ?? '',
        );
    }

    /**
     * @return array{key: string, label: string, item_label: string, help: string, fields: list<array<string, mixed>>}
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'label' => $this->label,
            'item_label' => $this->itemLabel,
            'help' => $this->help,
            'fields' => array_map(fn (AttributeFieldDefinition $field) => $field->toArray(), $this->fields),
        ];
    }

    /**
     * Laravel validation rules for request payload under the schema key.
     *
     * @return array<string, list<string|\Illuminate\Validation\Rules\In>>
     */
    public function validationRules(): array
    {
        $rules = [
            $this->key => ['nullable', 'array'],
            $this->key.'.*.id' => ['nullable', 'string', 'max:64'],
        ];

        foreach ($this->fields as $field) {
            $path = $this->key.'.*.'.$field->name;
            $fieldRules = [];

            if ($field->required) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            $fieldRules[] = match ($field->type) {
                'textarea' => 'string',
                'url' => 'string',
                'number' => 'numeric',
                'checkbox' => 'boolean',
                'select' => 'string',
                'image', 'icon' => 'string',
                default => 'string',
            };

            if ($field->type === 'url') {
                // Allow relative site paths (/about) as well as absolute URLs.
                $fieldRules[] = 'max:'.($field->max ?? 500);
            } elseif ($field->type === 'checkbox') {
                // boolean only
            } elseif ($field->type === 'select' && is_array($field->options) && $field->options !== []) {
                $fieldRules[] = Rule::in(array_keys($field->options));
            } elseif ($field->max !== null) {
                $fieldRules[] = 'max:'.$field->max;
            } elseif (in_array($field->type, ['text', 'textarea'], true)) {
                $fieldRules[] = 'max:'.($field->type === 'textarea' ? 20000 : 255);
            }

            $rules[$path] = $fieldRules;

            if ($field->type === 'image') {
                $rules[$this->key.'.*.'.$field->name.'_file'] = [
                    'nullable',
                    'file',
                    'max:5120',
                    'mimetypes:image/jpeg,image/png,image/webp,image/gif',
                ];
                $rules[$this->key.'.*.remove_'.$field->name] = ['nullable', 'boolean'];
            }
        }

        return $rules;
    }
}
