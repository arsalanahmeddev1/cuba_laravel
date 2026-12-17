<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDashboardSettingRequest extends FormRequest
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
            'logo_light_path' => ['nullable', 'string', 'max:500'],
            'logo_light_file' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif'],
            'remove_logo_light' => ['nullable', 'boolean'],
            'logo_dark_path' => ['nullable', 'string', 'max:500'],
            'logo_dark_file' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif'],
            'remove_logo_dark' => ['nullable', 'boolean'],
            'favicon_path' => ['nullable', 'string', 'max:500'],
            'favicon_file' => ['nullable', 'file', 'max:2048', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/x-icon,image/vnd.microsoft.icon'],
            'remove_favicon' => ['nullable', 'boolean'],
        ];
    }
}
