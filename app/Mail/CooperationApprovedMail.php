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

class CooperationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cooperation;

    /**
     * Create a new message instance.
     */
    public function __construct(CooperationRequest $cooperation)
    {
        $this->cooperation = $cooperation;
    }

    /**
     * Email subject
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Partnership Request Approved - INKA MULTI SOLUSI',
        );
    }

    /**
     * Email view
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cooperation-approved',
        );
    }

    /**
     * Attach cooperation document
     */
    public function attachments(): array
    {
        $document = $this->cooperation->documents
            ->where('nama_dokumen', 'Dokumen Persetujuan')
            ->first();

        if (!$document) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('public', $document->file_path)
                ->as('Dokumen-Kerja-Sama.pdf'),
        ];
    }
}

