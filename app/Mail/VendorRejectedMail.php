<?php
// app/Mail/VendorRejectedMail.php

namespace App\Mail;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vendor Registration Rejected - INKA MULTI SOLUSI',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-rejected',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}