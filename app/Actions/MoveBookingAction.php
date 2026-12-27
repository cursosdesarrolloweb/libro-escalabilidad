<?php

namespace App\Actions;

use App\Exceptions\EventSoldOutException;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class MoveBookingAction
{
    public function __invoke(Booking $booking, Event $newEvent): void
    {
        DB::transaction(function () use ($booking, $newEvent) {
            $updated = Event::whereKey($newEvent->id)
                ->where('seats_available', '>', 0)
                ->decrement('seats_available');

            if ($updated === 0) {
                throw new EventSoldOutException($newEvent);
            }

            Event::whereKey($booking->event_id)
                ->increment('seats_available');

            $booking->update(['event_id' => $newEvent->id]);
        });
    }
}
