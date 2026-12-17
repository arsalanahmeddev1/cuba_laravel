<?php

namespace App\Services;

use App\Models\EmailSetting;
use Illuminate\Support\Facades\Config;

class EmailSettingsService
{
    public function settings(): EmailSetting
    {
        return EmailSetting::current();
    }

    /**
     * Apply DB SMTP settings to the runtime mail config when host/from are present.
     */
    public function applyMailConfig(?EmailSetting $settings = null): bool
    {
        $settings ??= $this->settings();

        if (! filled($settings->host) || ! filled($settings->from_email)) {
            return false;
        }

        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.transport', 'smtp');
        Config::set('mail.mailers.smtp.host', $settings->host);
        Config::set('mail.mailers.smtp.port', (int) ($settings->port ?: 587));
        Config::set('mail.mailers.smtp.username', $settings->username);
        Config::set('mail.mailers.smtp.password', $settings->plainPassword());
        Config::set('mail.mailers.smtp.encryption', filled($settings->encryption) ? $settings->encryption : null);
        Config::set('mail.mailers.smtp.scheme', null);
        Config::set('mail.from.address', $settings->from_email);
        Config::set('mail.from.name', $settings->from_name ?: config('app.name'));

        return true;
    }

    /**
     * Recipients for enquiry notifications: from email + optional notification email.
     *
     * @return list<string>
     */
    public function enquiryRecipients(?EmailSetting $settings = null): array
    {
        $settings ??= $this->settings();
        $recipients = [];

        if (filled($settings->from_email)) {
            $recipients[] = (string) $settings->from_email;
        }

        if (filled($settings->notification_email)) {
            $recipients[] = (string) $settings->notification_email;
        }

        return array_values(array_unique(array_filter($recipients)));
    }
}
