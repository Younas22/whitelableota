<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    /**
     * Create a new message instance.
     */
    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
    }

    /** Sender identity: Admin → Email Settings, falling back to MAIL_FROM / app name. */
    private function sender(): \Illuminate\Mail\Mailables\Address
    {
        return new \Illuminate\Mail\Mailables\Address(
            \App\Models\Setting::getValue('sender_email', 'email') ?: config('mail.from.address'),
            \App\Models\Setting::getValue('sender_name', 'email') ?: config('app.name')
        );
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank you for contacting ' . config('app.name') . ' - Message Received',
            from: $this->sender(),
            replyTo: [\App\Models\Setting::getValue('contact_email', 'contact') ?: $this->sender()->address]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            html: 'emails.contact-confirmation',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}