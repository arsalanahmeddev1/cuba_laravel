<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateLayoutHeaderRequest;
use App\Services\Cms\SiteLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayoutHeaderController extends Controller
{
    public function edit(SiteLayoutService $layouts): View
    {
        return view('screens.admin.layouts.header', [
            'layout' => $layouts->settings(),
        ]);
    }

    public function update(UpdateLayoutHeaderRequest $request, SiteLayoutService $layouts): RedirectResponse
    {
        $layouts->updateHeader($request);

        return redirect()
            ->route('admin.layouts.header.edit')
            ->with('success', 'Header settings saved.');
    }
}
