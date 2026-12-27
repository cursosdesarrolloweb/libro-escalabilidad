<?php

namespace App\Jobs;

use App\Mail\AttendeesReady;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ExportAttendees implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $timeout = 30;

    public int $uniqueFor = 3600;

    public function __construct(public Event $event) {}

    public function uniqueId(): string
    {
        return (string) $this->event->id;
    }

    public function handle(): void
    {
        $path = "attendees/{$this->event->id}.csv";
        Storage::put($path, 'Reserva;Correo');

        $this->event->bookings()->with('user')->chunkById(4000, function ($bookings) use ($path) {
            Storage::append($path, $bookings->map(
                fn (Booking $booking) => "{$booking->id};{$booking->user->email}",
            )->implode("\n"));

            // Una pausa, para que la lista del festival tarde unos 20 segundos
            sleep(1);
        });

        Mail::to($this->event->organizer)->send(new AttendeesReady($this->event));
    }
}
