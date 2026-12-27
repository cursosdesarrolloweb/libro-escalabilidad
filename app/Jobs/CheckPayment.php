<?php

namespace App\Jobs;

use App\Models\Payment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckPayment implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public Payment $payment) {}

    public function handle(): void
    {
        $amount = Http::baseUrl(config('services.payments.url'))
            ->withToken(config('services.payments.token'))
            ->connectTimeout(3)
            ->timeout(10)
            ->get("/charges/{$this->payment->gateway_id}", ['amount' => $this->payment->amount])
            ->throw()
            ->json('amount');

        if ($amount !== $this->payment->amount) {
            Log::warning("Revisa el pago {$this->payment->id}");
        }
    }
}
