<?php

namespace App\Jobs;

use App\Enums\BookingStatus;
use App\Mail\EventReminder;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendReminders implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Event $event) {}

    public function handle(): void
    {
        $this->event->bookings()
            ->where('status', BookingStatus::Confirmed)
            ->whereNull('reminded_at')
            ->eachById(function (Booking $booking) {
                Mail::to($booking->user)
                    ->send(new EventReminder($booking));

                $booking->update(['reminded_at' => now()]);
            });
    }
}
