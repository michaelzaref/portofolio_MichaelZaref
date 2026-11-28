<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class ContactFormMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $senderMessage,
    ) {}

    public function envelope(): Envelope
    {
        $safeName = trim(preg_replace('/\s+/', ' ', $this->senderName) ?? '') ?: 'Visitor';

        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name') ?: config('portfolio.name', 'Michael Zaref'),
            ),
            subject: "{$safeName} sent a project inquiry",
            replyTo: [
                new Address($this->senderEmail, $safeName),
            ],
            using: [
                function (Email $message): void {
                    // Keep this looking like a normal personal notice, not bulk mail.
                    $message->getHeaders()->addTextHeader('X-Entity-Ref-ID', bin2hex(random_bytes(8)));
                },
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.contact-form-html',
            text: 'emails.contact-form',
        );
    }

    public function headers(): Headers
    {
        return new Headers(
            text: [
                'X-Mailer' => 'michaelzaref.online',
            ],
        );
    }
}
