<?php

namespace App\Jobs;

use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GenerateTicket implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    public function handle(): void
    {
        $ticket = Ticket::createOrFirst(
            ['booking_id' => $this->booking->id],
            ['code' => Str::random(10)],
        );

        Storage::put(
            "tickets/{$this->booking->id}.html",
            view('tickets.show', ['ticket' => $ticket])->render(),
        );
    }
}
