<?php

namespace App\Support;

use App\Mail\BookingReceived;
use App\Mail\NewBookingAlert;
use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

/**
 * Sends booking emails. A mail problem never breaks a booking:
 * failures are logged to the error log and to the booking history.
 */
class BookingMailer
{
    public static function newBooking(Booking $booking): void
    {
        $booking->loadMissing(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra']);

        self::send($booking, $booking->customer->email, new BookingReceived($booking),
            'Email επιβεβαίωσης παραλαβής στάλθηκε στον πελάτη', 'Το email στον πελάτη δεν στάλθηκε');

        $office = Setting::get('notify_email') ?: Setting::get('email');
        if ($office) {
            self::send($booking, $office, new NewBookingAlert($booking), null, 'Η ειδοποίηση στο γραφείο δεν στάλθηκε');
        }
    }

    private static function send(Booking $booking, string $to, $mailable, ?string $okMessage, string $failMessage): void
    {
        try {
            Mail::to($to)->send($mailable);
            if ($okMessage) {
                $booking->log('email', $okMessage);
            }
        } catch (\Throwable $e) {
            report($e);
            $booking->log('email_failed', $failMessage.' ('.$to.')');
        }
    }
}
