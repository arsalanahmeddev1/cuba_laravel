<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLayoutFooterRequest;
use App\Services\Cms\SiteLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayoutFooterController extends Controller
{
    public function edit(SiteLayoutService $layouts): View
    {
        return view('screens.admin.layouts.footer', [
            'layout' => $layouts->settings(),
        ]);
    }

    public function update(UpdateLayoutFooterRequest $request, SiteLayoutService $layouts): RedirectResponse
    {
        $layouts->updateFooter($request);

        return redirect()
            ->route('admin.layouts.footer.edit')
            ->with('success', 'Footer settings saved.');
    }
}
