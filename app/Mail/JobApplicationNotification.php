<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $applicantName,
        public string $applicantEmail,
        public string $position,
        public ?string $resumePath = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "New Job Application: {$this->position}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.job-application',
        );
    }
}
