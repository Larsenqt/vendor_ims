<?php

namespace App\Mail;

use App\Models\CooperationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CooperationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cooperation;
    public $rejectionReason;

    /**
     * Create a new message instance.
     */
    public function __construct(CooperationRequest $cooperation, ?string $rejectionReason = null)
    {
        $this->cooperation = $cooperation;
        $this->rejectionReason = $rejectionReason ?? $cooperation->rejection_reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Partnership Request Rejected - INKA MULTI SOLUSI',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cooperation-rejected',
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