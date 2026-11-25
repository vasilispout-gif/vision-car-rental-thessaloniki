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

    public static function depositRequest(Booking $booking, ?int $userId = null): bool
    {
        $booking->loadMissing(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra']);

        return self::send($booking, $booking->customer->email, new \App\Mail\DepositRequest($booking),
            'Email αιτήματος προκαταβολής στάλθηκε στον πελάτη', 'Το email αιτήματος προκαταβολής δεν στάλθηκε', $userId);
    }

    public static function contract(Booking $booking, ?int $userId = null): bool
    {
        $booking->loadMissing(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra', 'payments']);
        if (! $booking->customer->email) {
            $booking->log('email_failed', 'Το προσυμβόλαιο δεν στάλθηκε: ο πελάτης δεν έχει email', $userId);

            return false;
        }
        $ok = self::send($booking, $booking->customer->email, new \App\Mail\BookingConfirmed($booking),
            'Επιβεβαίωση με το προσυμβόλαιο στάλθηκε στον πελάτη', 'Το email με το προσυμβόλαιο δεν στάλθηκε', $userId);
        if ($ok) {
            $booking->update(['contract_sent_at' => now()]);
        }

        return $ok;
    }

    private static function send(Booking $booking, string $to, $mailable, ?string $okMessage, string $failMessage, ?int $userId = null): bool
    {
        try {
            Mail::to($to)->send($mailable);
            if ($okMessage) {
                $booking->log('email', $okMessage, $userId);
            }

            return true;
        } catch (\Throwable $e) {
            report($e);
            $booking->log('email_failed', $failMessage.' ('.$to.')', $userId);

            return false;
        }
    }
}
