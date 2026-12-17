<?php

namespace App\Services\Cms\Attributes;

/**
 * One configurable field inside a repeatable attribute item.
 *
 * Supported types: text, textarea, url, image, icon, number, checkbox, select.
 */
final class AttributeFieldDefinition
{
    /**
     * @param  array<string, string>|null  $options  value => label (select fields)
     * @param  array{name: string, type: string, label: string, required?: bool, max?: int, accept?: string, placeholder?: string, options?: array<string, string>}  $config
     */
    public function __construct(
        public readonly string $name,
        public readonly string $type,
        public readonly string $label,
        public readonly bool $required = false,
        public readonly ?int $max = null,
        public readonly ?string $accept = null,
        public readonly ?string $placeholder = null,
        public readonly ?array $options = null,
    ) {}

    /**
     * @param  array{name: string, type: string, label: string, required?: bool, max?: int, accept?: string, placeholder?: string, options?: array<string, string>}  $config
     */
    public static function fromArray(array $config): self
    {
        $options = $config['options'] ?? null;

        return new self(
            name: $config['name'],
            type: $config['type'],
            label: $config['label'],
            required: (bool) ($config['required'] ?? false),
            max: isset($config['max']) ? (int) $config['max'] : null,
            accept: $config['accept'] ?? null,
            placeholder: $config['placeholder'] ?? null,
            options: is_array($options) ? $options : null,
        );
    }

    /**
     * @return array{name: string, type: string, label: string, required: bool, max: int|null, accept: string|null, placeholder: string|null, options: array<string, string>|null}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'label' => $this->label,
            'required' => $this->required,
            'max' => $this->max,
            'accept' => $this->accept,
            'placeholder' => $this->placeholder,
            'options' => $this->options,
        ];
    }
}
