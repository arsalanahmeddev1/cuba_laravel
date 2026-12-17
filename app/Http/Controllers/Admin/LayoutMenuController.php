<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLayoutMenuRequest;
use App\Services\Cms\SiteLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LayoutMenuController extends Controller
{
    public function editHeader(SiteLayoutService $layouts): View
    {
        return $this->edit('header', $layouts);
    }

    public function updateHeader(UpdateLayoutMenuRequest $request, SiteLayoutService $layouts): RedirectResponse
    {
        return $this->update('header', $request, $layouts);
    }

    public function editFooter(SiteLayoutService $layouts): View
    {
        return $this->edit('footer', $layouts);
    }

    public function updateFooter(UpdateLayoutMenuRequest $request, SiteLayoutService $layouts): RedirectResponse
    {
        return $this->update('footer', $request, $layouts);
    }

    public function edit(string $location, SiteLayoutService $layouts): View
    {
        $this->assertLocation($location);

        $layout = $layouts->settings();
        $schema = $layouts->menuSchema($location);
        $items = $location === 'header'
            ? ($layout->header_menu ?? [])
            : ($layout->footer_menu ?? []);

        return view('screens.admin.layouts.menu', [
            'location' => $location,
            'layout' => $layout,
            'schema' => $schema,
            'items' => is_array($items) ? $items : [],
            'title' => $location === 'header' ? 'Header menu' : 'Footer menu',
        ]);
    }

    public function update(string $location, UpdateLayoutMenuRequest $request, SiteLayoutService $layouts): RedirectResponse
    {
        $this->assertLocation($location);
        $layouts->updateMenu($location, $request);

        $route = $location === 'header'
            ? 'admin.layouts.menus.header'
            : 'admin.layouts.menus.footer';

        return redirect()
            ->route($route)
            ->with('success', 'Menu saved.');
    }

    private function assertLocation(string $location): void
    {
        if (! in_array($location, ['header', 'footer'], true)) {
            throw new NotFoundHttpException;
        }
    }
}
