<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentGateway;

class PayBookingAction
{
    public function __construct(private PaymentGateway $gateway) {}

    public function __invoke(Booking $booking): Payment
    {
        $payment = $booking->payments()->create([
            'amount' => $booking->event->price,
            'status' => PaymentStatus::Pending,
        ]);

        $payment->update([
            'gateway_id' => $this->gateway->charge($payment),
            'status' => PaymentStatus::Completed,
        ]);
        $booking->update(['status' => BookingStatus::Confirmed]);

        return $payment;
    }
}
