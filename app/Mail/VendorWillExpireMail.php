<?php

namespace App\Mail;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorWillExpireMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $daysLeft;

    public function __construct(Vendor $vendor, $daysLeft)
    {
        $this->vendor = $vendor;
        $this->daysLeft = $daysLeft;
    }

    public function envelope(): Envelope
    {
        $subject = $this->daysLeft == 1 
            ? '⏰ LAST DAY: Vendor Registration Expires Tomorrow' 
            : "⏳ Vendor Registration Will Expire in {$this->daysLeft} Days";
        
        return new Envelope(
            subject: $subject . ' - INKA MULTI SOLUSI',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-will-expire',
        );
    }
}