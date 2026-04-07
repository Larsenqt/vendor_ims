<?php

namespace App\Mail;

use App\Models\VendorInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;

    public function __construct(VendorInvitation $invitation)
    {
        $this->invitation = $invitation;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation Rejected',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation-rejected',
        );
    }
}