<?php

namespace App\Jobs;

use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class AddToGuestList implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function handle(): void
    {
        $path = "guests/{$this->booking->event_id}.json";
        $guests = Storage::json($path) ?? [];

        $guests[$this->booking->id] = $this->booking->user->name;

        Storage::put($path, (string) json_encode($guests));
    }
}
