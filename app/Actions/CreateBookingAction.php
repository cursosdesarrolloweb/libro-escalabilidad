<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Exceptions\EventSoldOutException;
use App\Exceptions\PendingLimitException;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateBookingAction
{
    public function __invoke(User $user, Event $event): Booking
    {
        return DB::transaction(function () use ($user, $event) {
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($event->seats_available < 1) {
                throw new EventSoldOutException($event);
            }

            $pending = $event->bookings()
                ->where('status', BookingStatus::Pending)
                ->count();

            if ($pending >= $event->capacity / 5) {
                throw new PendingLimitException($event);
            }

            $event->decrement('seats_available');

            return $event->bookings()->create([
                'user_id' => $user->id,
                'status' => BookingStatus::Pending,
            ]);
        });
    }
}
