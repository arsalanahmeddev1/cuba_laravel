<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceCategoryRequest;
use App\Http\Requests\Admin\UpdateServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\Cms\AttributeImageProcessor;
use App\Services\Cms\Attributes\AttributeNormalizer;
use App\Services\Cms\Attributes\SectionAttributeRegistry;
use App\Services\Cms\HtmlSanitizer;
use App\Services\Cms\PageMediaService;
use App\Services\Cms\ServiceCategoryContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    public function index(Request $request): View
    {
        return view('screens.admin.services.categories.index', [
            'categories' => ServiceCategory::query()
                ->ordered()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.services.categories.create');
    }

    public function store(StoreServiceCategoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $slug = $validated['slug'];
        $defaults = ServiceCategoryContent::defaultsForSlug($slug) ?? [
            'hero_image' => null,
            'hero_image_alt' => '',
            'hero_image_w' => null,
            'hero_image_h' => null,
            'content' => ServiceCategoryContent::heroContentHtml($validated['name'], '', '', false),
            'related' => [],
            'gallery_title' => 'From our projects',
            'gallery' => [],
        ];

        $category = ServiceCategory::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'show_in_nav' => (bool) ($validated['show_in_nav'] ?? true),
            'featured_on_homepage' => (bool) ($validated['featured_on_homepage'] ?? false),
            'content_source' => $validated['content_source'],
            'meta_title' => $validated['meta_title'] ?? $validated['name'],
            'meta_description' => $validated['meta_description'] ?? null,
            'settings' => $defaults,
        ]);

        return redirect()
            ->route('admin.service-categories.edit', $category)
            ->with('success', 'Category created.');
    }

    public function edit(ServiceCategory $category): View
    {
        $settings = ServiceCategoryContent::migrateSettings(
            is_array($category->settings) ? $category->settings : []
        );
        if ($settings !== ($category->settings ?? [])) {
            $category->update(['settings' => $settings]);
        }

        return view('screens.admin.services.categories.edit', [
            'category' => $category,
            'settings' => $settings,
            'relatedSchema' => SectionAttributeRegistry::categoryRelated(),
            'gallerySchema' => SectionAttributeRegistry::categoryGallery(),
        ]);
    }

    public function update(
        UpdateServiceCategoryRequest $request,
        ServiceCategory $category,
        PageMediaService $media,
        HtmlSanitizer $sanitizer,
        AttributeNormalizer $attributes,
        AttributeImageProcessor $images
    ): RedirectResponse|JsonResponse {
        $validated = $request->validated();
        $settings = is_array($category->settings) ? $category->settings : [];
        $pageSlug = 'categories/'.$validated['slug'];

        $settings['hero_image_alt'] = $validated['hero_image_alt'] ?? ($settings['hero_image_alt'] ?? '');
        $settings['gallery_title'] = $validated['gallery_title'] ?? ($settings['gallery_title'] ?? 'From our projects');
        $settings['content'] = $sanitizer->sanitize($validated['content'] ?? '');
        $settings['hero_image'] = $media->normalizeUrl($settings['hero_image'] ?? ($validated['hero_image'] ?? null));

        if ($request->boolean('remove_hero_image')) {
            if ($media->relativeStoragePath($settings['hero_image'] ?? null) !== null) {
                $media->delete($settings['hero_image'] ?? null);
            }
            $settings['hero_image'] = null;
            $settings['hero_image_w'] = null;
            $settings['hero_image_h'] = null;
        }

        if ($request->hasFile('hero_image_file')) {
            if ($media->relativeStoragePath($settings['hero_image'] ?? null) !== null) {
                $media->delete($settings['hero_image'] ?? null);
            }
            $file = $request->file('hero_image_file');
            $settings['hero_image'] = $media->store($file, $pageSlug, 'hero');
            $size = @getimagesize($file->getPathname());
            if (is_array($size)) {
                $settings['hero_image_w'] = $size[0];
                $settings['hero_image_h'] = $size[1];
            }
        } elseif (filled($validated['hero_image'] ?? null)) {
            $settings['hero_image'] = $media->normalizeUrl($validated['hero_image']);
        }

        $relatedSchema = SectionAttributeRegistry::categoryRelated();
        $gallerySchema = SectionAttributeRegistry::categoryGallery();

        unset($settings['services']);

        $settings['related'] = $attributes->normalize(
            $images->apply(
                is_array($validated[$relatedSchema->key] ?? null) ? $validated[$relatedSchema->key] : [],
                $request,
                $relatedSchema,
                $pageSlug,
                'related'
            ),
            $relatedSchema
        );

        $settings['gallery'] = $attributes->normalize(
            $images->apply(
                is_array($validated[$gallerySchema->key] ?? null) ? $validated[$gallerySchema->key] : [],
                $request,
                $gallerySchema,
                $pageSlug,
                'gallery'
            ),
            $gallerySchema
        );

        $category->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'show_in_nav' => (bool) ($validated['show_in_nav'] ?? false),
            'featured_on_homepage' => (bool) ($validated['featured_on_homepage'] ?? false),
            'content_source' => $validated['content_source'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'settings' => $settings,
        ]);

        $message = 'Category saved.';
        session()->flash('success', $message);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('admin.service-categories.index'),
            ]);
        }

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', $message);
    }

    public function destroy(ServiceCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', 'Category deleted.');
    }
}
