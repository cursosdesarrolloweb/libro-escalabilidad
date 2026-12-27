<?php

namespace App\Actions;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PayBookingAction
{
    public function __construct(
        private ChargePaymentAction $chargePayment,
    ) {}

    public function __invoke(Booking $booking, string $key): Payment
    {
        $payment = DB::transaction(function () use ($booking, $key) {
            Booking::lockForUpdate()->findOrFail($booking->id);

            $payment = $booking->payments()
                ->where('status', '!=', PaymentStatus::Failed)
                ->first();

            return $payment ?? $booking->payments()->createOrFirst(
                ['idempotency_key' => $key],
                [
                    'amount' => $booking->event->price,
                    'status' => PaymentStatus::Pending,
                ],
            );
        });

        if ($payment->wasRecentlyCreated) {
            ($this->chargePayment)($payment);
        }

        return $payment;
    }
}
