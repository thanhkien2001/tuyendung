<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationResolved extends Mailable
{
    use Queueable, SerializesModels;

    public \App\Models\Application $application;

    /**
     * Create a new message instance.
     */
    public function __construct(\App\Models\Application $application)
    {
        $this->application = $application;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $status = $this->application->status === 'accepted' ? 'Được chấp thuận phỏng vấn' : 'Bị từ chối';
        $companyName = $this->application->job->company->companyProfile->company_name ?? $this->application->job->company->name;

        return new Envelope(
            subject: 'Kết quả ứng tuyển của bạn từ ' . $companyName . ' - ' . $status,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.application_resolved',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
