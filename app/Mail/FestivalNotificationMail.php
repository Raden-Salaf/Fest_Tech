<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FestivalNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Data yang akan digunakan untuk membangun isi email.
     */
    public function __construct(
        public string $heading,
        public string $messageText,
        public string $emailSubject,
        public ?string $preheader = null,
        public ?string $statusLabel = null,
        public ?string $statusColor = null,
        public ?string $actionUrl = null,
        public ?string $actionLabel = null,
        public ?string $additional = null,
    ) {
        //
    }

    /**
     * Menentukan subjek email.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailSubject,
        );
    }

    /**
     * Menentukan template dan data untuk email.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification',
            with: [
                'heading' => $this->heading,
                'messageText' => $this->messageText,
                'preheader' => $this->preheader,
                'statusLabel' => $this->statusLabel,
                'statusColor' => $this->statusColor,
                'actionUrl' => $this->actionUrl,
                'actionLabel' => $this->actionLabel,
                'additional' => $this->additional,
            ],
        );
    }

    /**
     * Daftar lampiran email.
     */
    public function attachments(): array
    {
        return [];
    }
}
