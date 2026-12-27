<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Exceptions\EventSoldOutException;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;

class CreateBookingAction
{
    public function __invoke(User $user, Event $event): Booking
    {
        if ($event->seats_available < 1) {
            throw new EventSoldOutException($event);
        }

        $event->update([
            'seats_available' => $event->seats_available - 1,
        ]);

        return $event->bookings()->create([
            'user_id' => $user->id,
            'status' => BookingStatus::Pending,
        ]);
    }
}
