<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Exceptions\EventSoldOutException;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateBookingAction
{
    public function __invoke(User $user, Event $event): Booking
    {
        return DB::transaction(function () use ($user, $event) {
            $updated = Event::whereKey($event->id)
                ->where('seats_available', '>', 0)
                ->decrement('seats_available');

            if ($updated === 0) {
                throw new EventSoldOutException($event);
            }

            return $event->bookings()->create([
                'user_id' => $user->id,
                'status' => BookingStatus::Pending,
            ]);
        });
    }
}
