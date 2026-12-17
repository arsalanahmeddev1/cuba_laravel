<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\Cms\PageMediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        return view('screens.admin.services.items.index', [
            'services' => Service::query()
                ->with('category')
                ->when($request->filled('category'), fn ($q) => $q->where('service_category_id', $request->integer('category')))
                ->ordered()
                ->get(),
            'categories' => ServiceCategory::query()->ordered()->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        return view('screens.admin.services.items.create', [
            'categories' => ServiceCategory::query()->ordered()->get(['id', 'name']),
        ]);
    }

    public function store(StoreServiceRequest $request, PageMediaService $media): RedirectResponse
    {
        $validated = $request->validated();
        $slug = $this->uniqueSlug($validated['slug'], $validated['service_category_id'] ?? null);

        $imagePath = $media->normalizeUrl($validated['image_path'] ?? null);
        $imageW = null;
        $imageH = null;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $imagePath = $media->store($file, 'services', $slug);
            $size = @getimagesize($file->getPathname());
            if (is_array($size)) {
                $imageW = $size[0];
                $imageH = $size[1];
            }
        }

        Service::query()->create([
            'service_category_id' => $validated['service_category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'heading_lines' => $validated['heading_lines'] ?? null,
            'description' => $validated['description'] ?? null,
            'points' => $validated['points'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $validated['image_alt'] ?? null,
            'image_w' => $imageW,
            'image_h' => $imageH,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created.');
    }

    public function edit(Service $service): View
    {
        return view('screens.admin.services.items.edit', [
            'service' => $service,
            'categories' => ServiceCategory::query()->ordered()->get(['id', 'name']),
        ]);
    }

    public function update(
        UpdateServiceRequest $request,
        Service $service,
        PageMediaService $media
    ): RedirectResponse {
        $validated = $request->validated();
        $slug = $this->uniqueSlug(
            $validated['slug'],
            $validated['service_category_id'] ?? null,
            $service->id
        );

        $imagePath = $media->normalizeUrl($service->image_path);
        $imageW = $service->image_w;
        $imageH = $service->image_h;

        if ($request->boolean('remove_image')) {
            if ($media->relativeStoragePath($imagePath) !== null) {
                $media->delete($imagePath);
            }
            $imagePath = null;
            $imageW = null;
            $imageH = null;
        }

        if ($request->hasFile('image_file')) {
            if ($media->relativeStoragePath($imagePath) !== null) {
                $media->delete($imagePath);
            }
            $file = $request->file('image_file');
            $imagePath = $media->store($file, 'services', $slug);
            $size = @getimagesize($file->getPathname());
            if (is_array($size)) {
                $imageW = $size[0];
                $imageH = $size[1];
            }
        } elseif (filled($validated['image_path'] ?? null) && ! $request->boolean('remove_image')) {
            $imagePath = $media->normalizeUrl($validated['image_path']);
        }

        $service->update([
            'service_category_id' => $validated['service_category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => $slug,
            'status' => $validated['status'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'heading_lines' => $validated['heading_lines'] ?? null,
            'description' => $validated['description'] ?? null,
            'points' => $validated['points'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $validated['image_alt'] ?? null,
            'image_w' => $imageW,
            'image_h' => $imageH,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service saved.');
    }

    public function destroy(Service $service, PageMediaService $media): RedirectResponse
    {
        if ($media->relativeStoragePath($service->image_path) !== null) {
            $media->delete($service->image_path);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted.');
    }

    private function uniqueSlug(string $slug, ?int $categoryId, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug) ?: 'service';
        $candidate = $base;
        $i = 2;

        while (
            Service::query()
                ->where('slug', $candidate)
                ->where('service_category_id', $categoryId)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$i;
            $i++;
        }

        return $candidate;
    }
}
