<?php

use App\Enums\BookingStatus;
use App\Jobs\GenerateTicket;
use App\Jobs\SendReminders;
use App\Mail\EventReminder;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

test('una reserva solo tiene una entrada', function () {
    Storage::fake();
    $booking = Booking::factory()->create();

    GenerateTicket::dispatchSync($booking);
    GenerateTicket::dispatchSync($booking);

    expect(Ticket::count())->toBe(1);
});

test('el recordatorio no se envía 2 veces', function () {
    Mail::fake();
    $booking = Booking::factory()->create(['status' => BookingStatus::Confirmed]);

    SendReminders::dispatchSync($booking->event);
    SendReminders::dispatchSync($booking->event);

    Mail::assertSentCount(1);
    Mail::assertSent(EventReminder::class);
});

test('sin la previsión del tiempo, el evento se ve igual', function () {
    Http::fake(['*/forecast*' => Http::failedConnection()]);
    $booking = Booking::factory()->create();

    $this->actingAs($booking->user)->get("/events/{$booking->event_id}")
        ->assertOk()
        ->assertSee('Ahora no podemos mostrar la previsión del tiempo.');
});
