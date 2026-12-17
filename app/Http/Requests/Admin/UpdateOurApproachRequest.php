<?php

namespace App\Http\Requests\Admin;

use App\Services\Cms\Attributes\SectionAttributeRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOurApproachRequest extends FormRequest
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
        $schema = SectionAttributeRegistry::ourApproach();

        return array_merge([
            'name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'logo_alt' => ['nullable', 'string', 'max:255'],
            'logo_file' => [
                'nullable',
                'file',
                'max:5120',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif',
            ],
            'remove_logo' => ['nullable', 'boolean'],
            'left_content' => ['required', 'string'],
            'right_content' => ['required', 'string'],
        ], $schema->validationRules());
    }
}
