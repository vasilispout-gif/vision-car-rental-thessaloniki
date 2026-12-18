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

/** To the office: a new booking came in from the site. Reply goes straight to the customer. */
class NewBookingAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        $b = $this->booking;

        return new Envelope(
            subject: \App\Support\Store::tag()."Νέα προκράτηση {$b->reference} · {$b->vehicle->name} · {$b->pickup_at->format('d/m')}–{$b->return_at->format('d/m')}",
            replyTo: [new Address($b->customer->email, $b->customer->full_name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-booking', with: ['b' => $this->booking, 's' => Setting::pluck('value', 'key')]);
    }
}
