<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class RegistrationRequestApproved extends Mailable implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public array $backoff = [60, 300, 900];

    /**
     * Create a new message instance.
     */
    public function __construct(
        public string $firstName,
        public string $trainingTitle,
        public string $startDate,
        public string $endDate,
        public string $url,
        public bool $isNewAccount,
    ) {
        $this->afterCommit();
    }


    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre demande d\'inscription est acceptée');
    }


    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.registration-request-approved',
            with: [
                'firstName' => $this->firstName,
                'trainingTitle' => $this->trainingTitle,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
                'url' => $this->url,
                'isNewAccount' => $this->isNewAccount,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
