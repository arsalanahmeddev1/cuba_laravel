<?php

namespace App\Http\Requests\Admin;

use App\Services\Cms\SiteLayoutService;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLayoutMenuRequest extends FormRequest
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
        $location = str_contains((string) $this->route()?->getName(), 'footer') ? 'footer' : 'header';
        $schema = app(SiteLayoutService::class)->menuSchema($location);

        return $schema->validationRules();
    }
}
