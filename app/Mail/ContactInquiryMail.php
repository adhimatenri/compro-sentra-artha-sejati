<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

final class ContactInquiryMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * @param array{
     *     name: string,
     *     company?: string|null,
     *     email: string,
     *     subject: string,
     *     message: string
     * } $inquiryData
     */
    public function __construct(
        public readonly array $inquiryData
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->inquiryData['email'], $this->inquiryData['name']),
            ],
            subject: '[Website RFQ] '.$this->inquiryData['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
        );
    }
}
