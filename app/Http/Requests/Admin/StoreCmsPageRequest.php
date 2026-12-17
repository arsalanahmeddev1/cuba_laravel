<?php

namespace App\Http\Requests\Admin;

use App\Models\CmsPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreCmsPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');
        if (! filled($slug) && filled($this->input('title'))) {
            $slug = Str::slug((string) $this->input('title'));
        } elseif (filled($slug)) {
            $slug = Str::slug((string) $slug);
        }

        $this->merge([
            'slug' => $slug,
            'status' => $this->input('status', 'active'),
            'template' => $this->input('template', 'default'),
        ]);
    }

    /**
     * @return array<string, list<string|\Illuminate\Validation\Rules\Unique|\Illuminate\Validation\Rules\In>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('cms_pages', 'slug')],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'template' => ['required', Rule::in(array_keys(CmsPage::TEMPLATES))],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'sections' => ['nullable', 'array'],
        ];
    }
}
