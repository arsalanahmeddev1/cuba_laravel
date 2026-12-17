<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayoutHeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:160'],
            'header_button_label' => ['nullable', 'string', 'max:80'],
            'header_button_url' => ['nullable', 'string', 'max:500'],
            'header_logo_path' => ['nullable', 'string', 'max:500'],
            'header_logo_file' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif'],
            'remove_header_logo' => ['nullable', 'boolean'],
            'favicon_path' => ['nullable', 'string', 'max:500'],
            'favicon_file' => ['nullable', 'file', 'max:2048', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/x-icon,image/vnd.microsoft.icon'],
            'remove_favicon' => ['nullable', 'boolean'],
        ];
    }
}
