<?php

namespace App\Jobs;

use App\Models\Booking;
use DateTimeInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Storage;

class AddToGuestList implements ShouldQueue
{
    use Queueable;

    public int $timeout = 30;

    public int $maxExceptions = 3;

    public function __construct(public Booking $booking) {}

    public function retryUntil(): DateTimeInterface
    {
        return now()->addMinutes(30);
    }

    /** @return list<object> */
    public function middleware(): array
    {
        $eventId = (string) $this->booking->event_id;

        return [
            (new WithoutOverlapping($eventId))
                ->releaseAfter(5)
                ->expireAfter(60),
        ];
    }

    public function handle(): void
    {
        $path = "guests/{$this->booking->event_id}.json";
        $guests = Storage::json($path) ?? [];

        $guests[$this->booking->id] = $this->booking->user->name;

        Storage::put($path, (string) json_encode($guests));
    }
}
