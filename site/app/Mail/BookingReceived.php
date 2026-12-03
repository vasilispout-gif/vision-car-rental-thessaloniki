<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** To the customer: we received your booking request. */
class BookingReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        $office = Setting::get('email');

        return new Envelope(
            subject: "Λάβαμε την προκράτησή σας {$this->booking->reference} · Vision Thessaloniki",
            replyTo: $office ? [new Address($office, 'Vision Thessaloniki')] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-received', with: ['b' => $this->booking, 's' => Setting::pluck('value', 'key')]);
    }
}
