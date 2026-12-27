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
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($booking->event_id === $newEvent->id) {
                return;
            }

            $events = Event::lockForUpdate()
                ->whereKey([$booking->event_id, $newEvent->id])
                ->orderBy('id')
                ->get()
                ->keyBy('id');
            $old = $events[$booking->event_id];
            $new = $events[$newEvent->id];

            if ($new->seats_available < 1) {
                throw new EventSoldOutException($new);
            }

            $new->decrement('seats_available');
            $old->increment('seats_available');
            $booking->update(['event_id' => $new->id]);
        }, attempts: 3);
    }
}
