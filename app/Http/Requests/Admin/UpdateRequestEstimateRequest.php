<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequestEstimateRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'eyebrow' => ['required', 'string', 'max:160'],
            'title_lines' => ['required', 'string', 'max:500'],
            'text' => ['required', 'string', 'max:5000'],
            'button_label' => ['required', 'string', 'max:120'],
            'button_url' => ['required', 'string', 'max:500'],
        ];
    }
}
