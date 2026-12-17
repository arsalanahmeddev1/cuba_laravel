<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCmsPageRequest;
use App\Models\CmsPage;
use App\Services\Cms\PageCloneService;
use App\Services\Cms\PageTemplateBlueprintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        return view('screens.admin.pages.index', [
            'pages' => CmsPage::query()
                ->withCount('sections')
                ->latest('updated_at')
                ->get(),
            'homeExists' => CmsPage::query()->where('slug', 'home')->exists(),
            'roofingExists' => CmsPage::query()->where('slug', 'roofing')->exists(),
            'restorationExists' => CmsPage::query()->where('slug', 'restoration')->exists(),
            'repeatedSectionsExists' => CmsPage::query()->where('slug', 'repeated-sections')->exists(),
            'contactExists' => CmsPage::query()->where('slug', 'contact')->exists(),
        ]);
    }

    public function create(PageTemplateBlueprintService $blueprints): View
    {
        $template = old('template', 'default');

        return view('screens.admin.pages.create', [
            'sections' => $blueprints->sectionsFor($template),
        ]);
    }

    public function templateFields(Request $request, PageTemplateBlueprintService $blueprints): View
    {
        $template = (string) $request->query('template', 'default');
        if (! array_key_exists($template, CmsPage::TEMPLATES)) {
            $template = 'default';
        }

        return view('screens.admin.pages.partials.create-template-fields', [
            'sections' => $blueprints->sectionsFor($template),
        ]);
    }

    public function store(StoreCmsPageRequest $request, PageCloneService $cloner): RedirectResponse
    {
        $page = $cloner->createFromRequest($request, $request->safe()->only([
            'title',
            'slug',
            'status',
            'template',
            'meta_title',
            'meta_description',
        ]));

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', 'Page created.');
    }

    public function storeContact(): RedirectResponse
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'contact'],
            [
                'title' => 'Contact',
                'status' => 'active',
                'meta_title' => 'Request an Estimate',
                'meta_description' => 'Request a roofing or contracting estimate from San Souci Roofing & General Contracting. Tell us about your project.',
            ]
        );

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', $page->wasRecentlyCreated ? 'Contact page created.' : 'Contact page already exists.');
    }

    public function storeHome(): RedirectResponse
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Home',
                'status' => 'active',
                'meta_title' => 'San Souci Roofing & General Contracting',
                'meta_description' => 'Roofing-led general contracting — cedar shake, asphalt, copper, siding, remodeling, decks and new construction.',
            ]
        );

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', $page->wasRecentlyCreated ? 'Home page created.' : 'Home page already exists.');
    }

    public function storeRoofing(): RedirectResponse
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'roofing'],
            [
                'title' => 'Roofing Services',
                'status' => 'active',
                'meta_title' => 'Roofing — Cedar Shake, Architectural Asphalt & Copper',
                'meta_description' => 'Cedar shake roofing, architectural asphalt roofing, copper roofing and custom copper flashing from San Souci Roofing & General Contracting.',
            ]
        );

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', $page->wasRecentlyCreated ? 'Roofing Services page created.' : 'Roofing Services page already exists.');
    }

    public function storeRestoration(): RedirectResponse
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'restoration'],
            [
                'title' => 'Restoration Services',
                'status' => 'active',
                'meta_title' => 'Water Damage & Mold Services',
                'meta_description' => 'Water damage services, mold-related inquiries, fire damage inquiries and insurance claims assistance from San Souci Roofing & General Contracting.',
            ]
        );

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', $page->wasRecentlyCreated ? 'Restoration Services page created.' : 'Restoration Services page already exists.');
    }

    public function storeRepeatedSections(): RedirectResponse
    {
        $page = CmsPage::query()->firstOrCreate(
            ['slug' => 'repeated-sections'],
            [
                'title' => 'Repeated Sections',
                'status' => 'active',
                'meta_title' => 'Repeated Sections',
                'meta_description' => 'Shared sections reused across the website.',
            ]
        );

        return redirect()
            ->route('admin.pages.sections.index', $page)
            ->with('success', $page->wasRecentlyCreated ? 'Repeated Sections created.' : 'Repeated Sections already exists.');
    }
}
