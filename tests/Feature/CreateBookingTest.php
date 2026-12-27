<?php

use App\Actions\CreateBookingAction;
use App\Exceptions\EventSoldOutException;
use App\Exceptions\PendingLimitException;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

test('reserva una plaza', function () {
    $event = Event::factory()->create(['seats_available' => 1]);

    app(CreateBookingAction::class)(User::factory()->create(), $event);

    expect($event->fresh()->seats_available)->toBe(0)
        ->and(Booking::count())->toBe(1);
});

test('no reserva si no quedan plazas', function () {
    $event = Event::factory()->create(['seats_available' => 0]);

    expect(fn () => app(CreateBookingAction::class)(User::factory()->create(), $event))
        ->toThrow(EventSoldOutException::class);
    expect(Booking::count())->toBe(0);
});

test('una persona no reserva 2 veces y la plaza vuelve a estar libre', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();
    app(CreateBookingAction::class)($user, $event);

    expect(fn () => app(CreateBookingAction::class)($user, $event))
        ->toThrow(UniqueConstraintViolationException::class);
    expect($event->fresh()->seats_available)->toBe(9);
});

test('no admite más reservas si hay demasiadas sin pagar', function () {
    $event = Event::factory()->create();
    Booking::factory(2)->create(['event_id' => $event]);

    expect(fn () => app(CreateBookingAction::class)(User::factory()->create(), $event))
        ->toThrow(PendingLimitException::class);
});
