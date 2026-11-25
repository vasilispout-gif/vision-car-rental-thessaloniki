<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

/** The pre-contract sent once the deposit is paid; signed at pickup. */
class PreContract
{
    public static function data(Booking $booking): array
    {
        $booking->loadMissing(['customer', 'vehicle', 'pickupLocation', 'returnLocation', 'extras.extra', 'payments']);

        return [
            'b' => $booking,
            'c' => $booking->customer,
            's' => Setting::pluck('value', 'key'),
            'terms' => Setting::get('terms_el'),
        ];
    }

    public static function pdf(Booking $booking)
    {
        return Pdf::loadView('contracts.pre-contract', self::data($booking) + ['printable' => false])
            ->setPaper('a4')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false, 'chroot' => public_path()]);
    }
}
