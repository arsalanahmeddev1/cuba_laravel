<?php

namespace App\Http\Requests\Admin;

use App\Services\Cms\Attributes\SectionAttributeRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoofingListingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $schema = SectionAttributeRegistry::roofingListings();

        return array_merge([
            'name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ], $schema->validationRules());
    }

    protected function prepareForValidation(): void
    {
        $items = $this->input('attributes', []);
        if (! is_array($items)) {
            return;
        }

        foreach ($items as $i => $item) {
            if (! is_array($item)) {
                continue;
            }
            if (array_key_exists('featured', $item)) {
                $featured = $item['featured'];
                if (is_array($featured)) {
                    $featured = end($featured);
                }
                $items[$i]['featured'] = filter_var($featured, FILTER_VALIDATE_BOOLEAN);
            }
            foreach (['remove_image', 'remove_second_image'] as $flag) {
                if (array_key_exists($flag, $item)) {
                    $flagValue = $item[$flag];
                    if (is_array($flagValue)) {
                        $flagValue = end($flagValue);
                    }
                    $items[$i][$flag] = filter_var($flagValue, FILTER_VALIDATE_BOOLEAN);
                }
            }
        }

        $this->merge(['attributes' => $items]);
    }
}
