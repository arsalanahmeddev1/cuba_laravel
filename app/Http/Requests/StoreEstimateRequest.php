<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEstimateRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'min:1', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'service' => ['required', 'string', 'max:80'],
            'project_location' => ['nullable', 'string', 'max:200'],
            'preferred_contact' => ['required', Rule::in(['email', 'phone', 'either'])],
            'description' => ['required', 'string', 'min:10', 'max:4000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Please enter your name',
            'email.required' => 'Please enter a valid email',
            'email.email' => 'Please enter a valid email',
            'service.required' => 'Please choose a service',
            'description.required' => 'A sentence or two about the project helps us prepare',
            'description.min' => 'A sentence or two about the project helps us prepare',
        ];
    }
}
