<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactNotification extends Mailable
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
            subject: 'New Contact Message - ' . $this->contact->subject,
            from: $this->sender(),
            replyTo: [$this->contact->email]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            html: 'emails.contact-notification',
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