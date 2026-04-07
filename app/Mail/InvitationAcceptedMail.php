<?php

namespace App\Mail;

use App\Models\VendorInvitation;
use App\Models\CooperationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationAcceptedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $invitation;
    public $cooperationRequest;

    public function __construct(VendorInvitation $invitation, CooperationRequest $cooperationRequest)
    {
        $this->invitation = $invitation;
        $this->cooperationRequest = $cooperationRequest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation Accepted - Cooperation Request Created',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invitation-accepted',
        );
    }
}