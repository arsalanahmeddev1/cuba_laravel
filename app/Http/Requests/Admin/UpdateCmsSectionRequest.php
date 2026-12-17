<?php

namespace App\Http\Requests\Admin;

use App\Models\CmsPageSection;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCmsSectionRequest extends FormRequest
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
        /** @var CmsPageSection $section */
        $section = $this->route('section');
        $type = $section->type ?? $section->slug;

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];

        if (in_array($type, ['roofing_hero', 'roofing-hero'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
        }

        if (in_array($type, ['roofing_projects', 'roofing-projects'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::roofingProjects()->validationRules());
        }

        if (in_array($type, ['roofing_faq', 'roofing-faq'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::roofingFaq()->validationRules());
        }

        if (in_array($type, ['roofing_cta', 'roofing-cta'], true)) {
            $rules['content'] = ['required', 'string'];
        }

        if (in_array($type, ['roofing_expertise', 'roofing-expertise'], true)) {
            $rules['content'] = ['required', 'string'];
        }

        if (in_array($type, ['property_damage_restoration', 'property-damage-restoration'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['disclaimer'] = ['required', 'string'];
        }

        if (in_array($type, ['why_san_souci', 'why-san-souci'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:5120',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
            $rules = array_merge($rules, SectionAttributeRegistry::whySanSouci()->validationRules());
        }

        if (in_array($type, ['beyond_the_roof', 'beyond-the-roof'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::beyondTheRoof()->validationRules());
        }

        if (in_array($type, ['selected_work', 'selected-work'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['footer'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::selectedWork()->validationRules());
        }

        if (in_array($type, ['how_projects_work', 'how-projects-work'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::howProjectsWork()->validationRules());
        }

        if (in_array($type, ['our_work_hero', 'our-work-hero'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
        }

        if (in_array($type, ['our_work_gallery', 'our-work-gallery'], true)) {
            $rules = array_merge($rules, SectionAttributeRegistry::ourWorkGallery()->validationRules());
        }

        if (in_array($type, ['our_work_story', 'our-work-commercial', 'our-work-barn'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::ourWorkStory()->validationRules());
        }

        if (in_array($type, ['about_hero', 'about-hero'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
        }

        if (in_array($type, ['about_intro', 'about-intro', 'about_logo', 'about-logo'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:5120',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
        }

        if (in_array($type, ['about_values', 'about-values'], true)) {
            $rules = array_merge($rules, SectionAttributeRegistry::aboutValues()->validationRules());
        }

        if (in_array($type, ['contact_intro', 'contact-intro'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules = array_merge($rules, SectionAttributeRegistry::contactSteps()->validationRules());
        }

        if (in_array($type, ['restoration_hero', 'restoration-hero'], true)) {
            $rules['content'] = ['required', 'string'];
            $rules['background_media_file'] = [
                'nullable',
                'file',
                'max:10240',
                'mimetypes:image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime',
            ];
            $rules['remove_background_media'] = ['nullable', 'boolean'];
        }

        if (in_array($type, ['restoration_listings', 'restoration-listings'], true)) {
            $rules = array_merge($rules, SectionAttributeRegistry::restorationListings()->validationRules());
        }

        if (in_array($type, ['restoration_cta', 'restoration-cta'], true)) {
            $rules['content'] = ['required', 'string'];
        }

        if (in_array($type, ['page_body', 'page-body'], true)) {
            $rules['content'] = ['required', 'string'];
        }

        return $rules;
    }
}
