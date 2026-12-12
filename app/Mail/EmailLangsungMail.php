<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EmailLangsungMail extends Mailable
{
    use Queueable;

    /**
     * Create a new message instance.
     *
     * @param  array<int, UploadedFile>  $lampiran
     */
    public function __construct(
        public string $subjek,
        public string $pesan,
        public string $namaPengirim,
        public string $emailPengirim,
        public array $lampiran = [],
        public string $trackingUrl = '',
        public string $bukaSuratUrl = '',
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->emailPengirim, $this->namaPengirim)],
            subject: $this->subjek,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.email-langsung',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return array_map(
            fn (UploadedFile $file): Attachment => Attachment::fromPath($file->getRealPath())
                ->as($file->getClientOriginalName())
                ->withMime($file->getMimeType()),
            $this->lampiran,
        );
    }
}
