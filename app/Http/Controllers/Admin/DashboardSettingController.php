<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateDashboardSettingRequest;
use App\Services\DashboardSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardSettingController extends Controller
{
    public function edit(DashboardSettingsService $dashboardSettings): View
    {
        return view('screens.admin.settings.dashboard', [
            'settings' => $dashboardSettings->settings(),
        ]);
    }

    public function update(UpdateDashboardSettingRequest $request, DashboardSettingsService $dashboardSettings): RedirectResponse|JsonResponse
    {
        $dashboardSettings->update($request);

        $message = 'Dashboard settings saved.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => route('admin.settings.dashboard.edit'),
            ]);
        }

        return redirect()
            ->route('admin.settings.dashboard.edit')
            ->with('success', $message);
    }
}
