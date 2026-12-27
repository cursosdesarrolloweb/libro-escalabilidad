<?php

use App\Actions\PayBookingAction;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Jobs\GenerateTicket;
use App\Mail\BookingConfirmation;
use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

beforeEach(function () {
    Mail::fake();
    Queue::fake();
    $this->booking = Booking::factory()->create();
    $this->pay = fn (string $key) => app(PayBookingAction::class)($this->booking, $key);
});

test('el mismo formulario cobra una sola vez', function () {
    Http::fake(['*/charges' => Http::response(['id' => 'ch_1'])]);
    $key = (string) Str::uuid();

    ($this->pay)($key);
    ($this->pay)($key);
    ($this->pay)((string) Str::uuid());

    Http::assertSentCount(1);
    expect($this->booking->fresh()->status)->toBe(BookingStatus::Confirmed);
    Mail::assertQueuedCount(1);
    Queue::assertPushed(GenerateTicket::class, 1);
});

test('después de un rechazo se puede pagar otra vez', function () {
    Http::fakeSequence()->push([], 402)->push(['id' => 'ch_1']);

    expect(($this->pay)((string) Str::uuid())->status)->toBe(PaymentStatus::Failed)
        ->and(($this->pay)((string) Str::uuid())->status)->toBe(PaymentStatus::Completed);
});

test('sin respuesta, el pago sigue pendiente y no se cobra otro', function () {
    Http::fake(['*/charges' => Http::failedConnection()]);

    ($this->pay)((string) Str::uuid());
    ($this->pay)((string) Str::uuid());

    expect($this->booking->payments()->sole()->status)->toBe(PaymentStatus::Pending);
    Mail::assertNotQueued(BookingConfirmation::class);
});

test('repite un error del servicio, pero no un rechazo', function (int $status, int $calls) {
    Http::fake(['*/charges' => Http::response([], $status)]);

    ($this->pay)((string) Str::uuid());

    Http::assertSentCount($calls);
})->with([[402, 1], [503, 2]]);
