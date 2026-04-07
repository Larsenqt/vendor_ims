<?php

namespace App\Mail;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VendorApprovedMail extends Mailable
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
            subject: 'Vendor Registration Approved - INKA MULTI SOLUSI',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-approved',
        );
    }

    public function attachments(): array
    {
        $attachments = [];
        
        if ($this->vendor->approved_document && \Storage::disk('public')->exists($this->vendor->approved_document)) {
            $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromStorageDisk('public', $this->vendor->approved_document)
                ->as('Surat_Persetujuan_Vendor.pdf')
                ->withMime('application/pdf');
        }
        
        return $attachments;
    }
}