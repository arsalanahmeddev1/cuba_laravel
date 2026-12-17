<?php

namespace App\Mail;

use App\Models\EstimateRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnquirySubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public EstimateRequest $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New estimate enquiry — '.$this->enquiry->full_name,
            replyTo: [$this->enquiry->email],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.enquiry-submitted',
            with: [
                'enquiry' => $this->enquiry,
            ],
        );
    }
}
