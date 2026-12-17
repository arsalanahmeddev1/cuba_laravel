<?php

namespace App\Http\Requests\Admin;

use App\Models\ServiceCategory;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceCategoryRequest extends FormRequest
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
        /** @var ServiceCategory $category */
        $category = $this->route('category');
        $related = SectionAttributeRegistry::categoryRelated();
        $gallery = SectionAttributeRegistry::categoryGallery();

        $rules = array_merge([
            'name' => ['required', 'string', 'max:160'],
            'slug' => [
                'required',
                'string',
                'max:160',
                'alpha_dash',
                Rule::unique('service_categories', 'slug')->ignore($category->id),
            ],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'show_in_nav' => ['nullable', 'boolean'],
            'featured_on_homepage' => ['nullable', 'boolean'],
            'content_source' => ['required', Rule::in(['category', 'page'])],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'hero_image_file' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'gallery_title' => ['nullable', 'string', 'max:160'],
        ], $related->validationRules(), $gallery->validationRules());

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_in_nav' => $this->boolean('show_in_nav'),
            'featured_on_homepage' => $this->boolean('featured_on_homepage'),
            'remove_hero_image' => $this->boolean('remove_hero_image'),
            'slug' => strtolower((string) $this->input('slug', '')),
        ]);

        foreach (['related', 'gallery'] as $key) {
            $items = $this->input($key, []);
            if (! is_array($items)) {
                continue;
            }

            foreach ($items as $i => $item) {
                if (! is_array($item)) {
                    continue;
                }
                foreach (['remove_image'] as $flag) {
                    if (array_key_exists($flag, $item)) {
                        $flagValue = $item[$flag];
                        if (is_array($flagValue)) {
                            $flagValue = end($flagValue);
                        }
                        $items[$i][$flag] = filter_var($flagValue, FILTER_VALIDATE_BOOLEAN);
                    }
                }
            }

            $this->merge([$key => $items]);
        }
    }
}
