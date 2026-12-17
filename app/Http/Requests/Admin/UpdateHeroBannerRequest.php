<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHeroBannerRequest extends FormRequest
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
        $template = $this->input('template', 'home');

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'template' => ['required', Rule::in(['default', 'home'])],
            'media_type' => ['required', Rule::in(['image', 'video'])],
            'background_media_file' => [
                'nullable',
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime',
            ],
            'remove_background_media' => ['nullable', 'boolean'],
            'content' => ['required', 'string'],
        ];

        if ($template === 'default') {
            $rules['title'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }
}
