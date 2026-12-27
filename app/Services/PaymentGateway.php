<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Throwable;

class PaymentGateway
{
    public function charge(Payment $payment): string
    {
        return Http::baseUrl(config('services.payments.url'))
            ->withToken(config('services.payments.token'))
            ->withHeaders([
                'Idempotency-Key' => $payment->idempotency_key,
            ])
            ->connectTimeout(3)
            ->timeout(5)
            ->retry(2, 500, when: fn (Throwable $exception) =>
                $exception instanceof ConnectionException
                || ($exception instanceof RequestException
                    && $exception->response->serverError()))
            ->post('/charges', ['amount' => $payment->amount])
            ->throw()
            ->json('id');
    }
}
