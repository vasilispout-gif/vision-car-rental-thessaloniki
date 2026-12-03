<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Setting;
use App\Support\PreContract;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** To the customer: deposit received, booking confirmed, pre-contract attached. */
class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        $office = Setting::get('email');

        return new Envelope(
            subject: "Η κράτησή σας {$this->booking->reference} επιβεβαιώθηκε · Vision Thessaloniki",
            replyTo: $office ? [new Address($office, 'Vision Thessaloniki')] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-confirmed', with: ['b' => $this->booking, 's' => Setting::pluck('value', 'key')]);
    }

    public function attachments(): array
    {
        $b = $this->booking;

        return [Attachment::fromData(fn () => PreContract::pdf($b)->output(), "Vision-{$b->reference}.pdf")->withMime('application/pdf')];
    }
}
