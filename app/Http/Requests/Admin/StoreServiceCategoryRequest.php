<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreServiceCategoryRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('service_categories', 'slug')],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'show_in_nav' => ['nullable', 'boolean'],
            'featured_on_homepage' => ['nullable', 'boolean'],
            'content_source' => ['required', Rule::in(['category', 'page'])],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_in_nav' => $this->boolean('show_in_nav'),
            'featured_on_homepage' => $this->boolean('featured_on_homepage'),
            'slug' => strtolower((string) $this->input('slug', '')),
        ]);
    }
}
