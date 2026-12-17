<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateEmailSettingRequest;
use App\Services\EmailSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmailSettingController extends Controller
{
    public function edit(EmailSettingsService $emailSettings): View
    {
        return view('screens.admin.settings.email', [
            'settings' => $emailSettings->settings(),
        ]);
    }

    public function update(UpdateEmailSettingRequest $request, EmailSettingsService $emailSettings): RedirectResponse
    {
        $settings = $emailSettings->settings();
        $validated = $request->validated();

        $payload = [
            'host' => $validated['host'] ?? null,
            'port' => $validated['port'] ?? null,
            'username' => $validated['username'] ?? null,
            'encryption' => $validated['encryption'] ?: null,
            'from_email' => $validated['from_email'] ?? null,
            'from_name' => $validated['from_name'] ?? null,
            'notification_email' => $validated['notification_email'] ?? null,
        ];

        if (filled($validated['password'] ?? null)) {
            $payload['password'] = $validated['password'];
        }

        $settings->fill($payload);
        $settings->save();

        return redirect()
            ->route('admin.settings.email.edit')
            ->with('success', 'Email settings saved.');
    }
}
