<?php

namespace App\Mail;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfferLetterMail extends Mailable
{

    use Queueable, SerializesModels;


    public function __construct(
        public Employee $employee,
        public string $pdfPath,
        public $tenant
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Offer Letter',
        );
    }


    


   /* public function content(): Content
    {
        return new Content(
            markdown: 'emails.offer-letter',
            with: [
                'employee' => $this->employee,
                'tenant' => $this->tenant,
            ],
        );
    }*/

    public function content(): Content
    {
        return new Content(
            view: 'emails.offer-letter',
            with: [
                'employee' => $this->employee,
                'tenant' => $this->tenant,
            ],
        );
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath($this->pdfPath)
                ->as('Offer-Letter.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
