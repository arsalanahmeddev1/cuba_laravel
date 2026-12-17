<?php

namespace App\Services;

use App\Mail\EnquirySubmittedMail;
use App\Models\EstimateRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EstimateRequestService
{
    public function __construct(
        private readonly EmailSettingsService $emailSettings,
    ) {}

    /**
     * @param  array{full_name: string, email: string, phone?: string|null, service: string, project_location?: string|null, preferred_contact: string, description: string}  $data
     */
    public function create(array $data): EstimateRequest
    {
        $enquiry = EstimateRequest::query()->create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => filled($data['phone'] ?? null) ? $data['phone'] : null,
            'service' => $data['service'],
            'project_location' => filled($data['project_location'] ?? null) ? $data['project_location'] : null,
            'preferred_contact' => $data['preferred_contact'],
            'description' => $data['description'],
            'created_at' => now(),
        ]);

        $this->notify($enquiry);

        return $enquiry;
    }

    public function notify(EstimateRequest $enquiry): void
    {
        $settings = $this->emailSettings->settings();

        if (! $this->emailSettings->applyMailConfig($settings)) {
            Log::info('Enquiry saved without email: SMTP settings incomplete.', [
                'enquiry_id' => $enquiry->id,
            ]);

            return;
        }

        $recipients = $this->emailSettings->enquiryRecipients($settings);
        if ($recipients === []) {
            return;
        }

        try {
            Mail::to($recipients)->send(new EnquirySubmittedMail($enquiry));
        } catch (\Throwable $e) {
            Log::error('Failed to send enquiry email.', [
                'enquiry_id' => $enquiry->id,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
