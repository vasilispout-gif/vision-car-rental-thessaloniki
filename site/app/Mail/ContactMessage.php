<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** To the office: a message from the contact form. Reply goes straight to the sender (if they gave an email). */
class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $data) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: \App\Support\Store::tag().'Μήνυμα επικοινωνίας · '.$this->data['name'],
            replyTo: ! empty($this->data['email']) ? [new Address($this->data['email'], $this->data['name'])] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message', with: ['m' => $this->data, 's' => Setting::pluck('value', 'key')]);
    }
}
