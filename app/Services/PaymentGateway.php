<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class PaymentGateway
{
    public function charge(Payment $payment): string
    {
        return Http::baseUrl(config('services.payments.url'))
            ->withToken(config('services.payments.token'))
            ->post('/charges', ['amount' => $payment->amount])
            ->throw()
            ->json('id');
    }
}
