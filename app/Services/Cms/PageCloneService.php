<?php

namespace App\Services\Cms;

use App\Models\CmsPage;
use App\Models\CmsPageSection;
use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageCloneService
{
    public function __construct(
        private readonly PageTemplateBlueprintService $blueprints,
        private readonly PageMediaService $media,
        private readonly HtmlSanitizer $sanitizer,
        private readonly AttributeNormalizer $attributes,
    ) {}

    public function createFromRequest(Request $request, array $pageData): CmsPage
    {
        return DB::transaction(function () use ($request, $pageData) {
            $page = CmsPage::query()->create($pageData);
            $template = (string) ($page->template ?? 'default');
            $blueprint = $this->blueprints->sectionsFor($template);
            $posted = is_array($request->input('sections')) ? $request->input('sections') : [];

            foreach ($blueprint as $sectionDef) {
                $slug = $sectionDef['slug'];
                $input = is_array($posted[$slug] ?? null) ? $posted[$slug] : [];
                $settings = $this->buildSettings($request, $page, $sectionDef, $input);

                $page->sections()->create([
                    'slug' => $slug,
                    'name' => $sectionDef['name'],
                    'type' => $sectionDef['type'],
                    'sort_order' => $sectionDef['sort_order'],
                    'status' => 'active',
                    'settings' => $settings,
                ]);
            }

            return $page->fresh('sections');
        });
    }

    /**
     * @param  array<string, mixed>  $sectionDef
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function buildSettings(Request $request, CmsPage $page, array $sectionDef, array $input): array
    {
        $settings = is_array($sectionDef['settings'] ?? null) ? $sectionDef['settings'] : [];
        $slug = $sectionDef['slug'];
        $type = $sectionDef['type'];

        foreach ($sectionDef['extra_fields'] ?? [] as $field) {
            if (array_key_exists($field, $input)) {
                $settings[$field] = is_string($input[$field]) ? trim($input[$field]) : $input[$field];
            }
        }

        foreach ($sectionDef['html_fields'] ?? [] as $field) {
            if (array_key_exists($field, $input)) {
                $settings[$field] = $this->sanitizer->sanitize((string) ($input[$field] ?? ''));
            }
        }

        foreach ($sectionDef['media_fields'] ?? [] as $field) {
            $sectionFiles = $request->file('sections')[$slug] ?? [];
            $file = is_array($sectionFiles) ? ($sectionFiles["{$field}_file"] ?? null) : null;
            $remove = filter_var($input["remove_{$field}"] ?? false, FILTER_VALIDATE_BOOLEAN);

            if ($remove) {
                $settings[$field] = null;
            } elseif ($file) {
                $settings[$field] = $this->media->store($file, $page->slug, $slug);
                if ($field === 'media_path') {
                    $mime = $file->getMimeType() ?? '';
                    $settings['media_type'] = str_starts_with($mime, 'video/') ? 'video' : 'image';
                }
            } elseif (array_key_exists($field, $input) && is_string($input[$field]) && $input[$field] !== '') {
                $settings[$field] = $this->media->normalizeUrl($input[$field]);
            }
        }

        $schema = SectionAttributeRegistry::for($type);
        if ($schema) {
            $rawItems = $input[$schema->key] ?? ($settings[$schema->key] ?? []);
            if (! is_array($rawItems)) {
                $rawItems = [];
            }
            $settings[$schema->key] = $this->attributes->normalize($rawItems, $schema);
        }

        if ($type === 'hero_banner' && ($settings['template'] ?? '') === '') {
            $settings['template'] = 'default';
        }

        if ($type === 'hero_banner' && empty($settings['title']) && filled($page->title)) {
            $settings['title'] = $page->title;
        }

        return $settings;
    }
}
