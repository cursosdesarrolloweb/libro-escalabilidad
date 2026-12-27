<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Jobs\GenerateTicket;
use App\Mail\BookingConfirmation;
use App\Models\Payment;
use App\Services\PaymentGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ChargePaymentAction
{
    public function __construct(private PaymentGateway $gateway) {}

    public function __invoke(Payment $payment): void
    {
        try {
            $id = $this->gateway->charge($payment);
        } catch (RequestException|ConnectionException $exception) {
            report($exception);

            if ($exception instanceof RequestException
                && $exception->response->status() === 402) {
                $payment->update([
                    'status' => PaymentStatus::Failed,
                ]);
            }

            return;
        }

        DB::transaction(function () use ($payment, $id) {
            $payment->update([
                'gateway_id' => $id,
                'status' => PaymentStatus::Completed,
            ]);
            $payment->booking->update([
                'status' => BookingStatus::Confirmed,
            ]);
        });

        $booking = $payment->booking;

        Mail::to($booking->user)
            ->queue(new BookingConfirmation($booking));
        GenerateTicket::dispatch($booking);
    }
}
