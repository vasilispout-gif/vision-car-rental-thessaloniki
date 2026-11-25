<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Collection;

/** To the office: documents and services that are due. */
class FleetReminders extends Mailable
{
    use Queueable;

    public function __construct(public Collection $items) {}

    public function envelope(): Envelope
    {
        $overdue = $this->items->where('level', 'overdue')->count();

        return new Envelope(subject: 'Υπενθυμίσεις στόλου: '.$this->items->count().($overdue ? " ({$overdue} έχουν λήξει)" : ''));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.fleet-reminders', with: ['items' => $this->items, 's' => Setting::pluck('value', 'key')]);
    }
}
