<?php

namespace App\Jobs;

use App\Models\Payment;
use DateTimeInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Queue\Middleware\ThrottlesExceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckPayment implements ShouldQueue
{
    use Queueable;

    public int $maxExceptions = 1;

    public function __construct(public Payment $payment) {}

    public function retryUntil(): DateTimeInterface
    {
        return now()->addHours(12);
    }

    /** @return list<object> */
    public function middleware(): array
    {
        return [
            (new ThrottlesExceptions(5, 120))
                ->backoff(1)
                ->when(fn (Throwable $e) =>
                    $e instanceof ConnectionException
                    || ($e instanceof RequestException
                        && ($e->response->serverError()
                            || $e->response->tooManyRequests())))
                ->report(),
        ];
    }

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
