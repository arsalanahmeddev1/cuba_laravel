<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayoutFooterRequest extends FormRequest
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
            'footer_paragraph' => ['nullable', 'string', 'max:2000'],
            'footer_parent_line' => ['nullable', 'string', 'max:255'],
            'footer_contact_text' => ['nullable', 'string', 'max:2000'],
            'footer_button_label' => ['nullable', 'string', 'max:80'],
            'footer_button_url' => ['nullable', 'string', 'max:500'],
            'footer_logo_path' => ['nullable', 'string', 'max:500'],
            'footer_logo_file' => ['nullable', 'file', 'max:5120', 'mimetypes:image/jpeg,image/png,image/webp,image/gif'],
            'remove_footer_logo' => ['nullable', 'boolean'],
        ];
    }
}
