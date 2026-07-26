<?php

namespace App\Jobs;

use App\Mail\ContactFormNotification;
use App\Mail\JobApplicationNotification;
use App\Mail\NewsletterWelcome;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendEmailNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public string $emailClass;

    public string $recipient;

    public array $params;

    public function __construct(string $emailClass, string $recipient, array $params = [])
    {
        $this->emailClass = $emailClass;
        $this->recipient = $recipient;
        $this->params = $params;
    }

    public function handle(): void
    {
        $mailable = match ($this->emailClass) {
            'contact' => new ContactFormNotification(...array_map(fn ($v) => is_string($v) ? (object) ['subject' => $v] : $v, $this->params)),
            'job_application' => new JobApplicationNotification(
                $this->params['name'] ?? '',
                $this->params['email'] ?? '',
                $this->params['position'] ?? '',
                $this->params['resume_path'] ?? null,
            ),
            'newsletter_welcome' => new NewsletterWelcome($this->params['email'] ?? ''),
            default => throw new \InvalidArgumentException("Unknown email class: {$this->emailClass}"),
        };

        Mail::to($this->recipient)->send($mailable);
    }

    public function failed(Throwable $exception): void
    {
        \Log::error("Email notification failed for {$this->emailClass} to {$this->recipient}: " . $exception->getMessage());
    }
}
