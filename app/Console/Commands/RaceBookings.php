<?php

namespace App\Console\Commands;

use App\Actions\CreateBookingAction;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Concurrency;

/** 2 personas reservan a la vez en 10 eventos que solo tienen 1 plaza. */
class RaceBookings extends Command
{
    protected $signature = 'bookings:race';

    protected $description = '2 personas reservan a la vez la última plaza de 10 eventos';

    public function handle(): void
    {
        [$first, $second] = User::factory(2)->create();
        $events = Event::factory(10)->create([
            'organizer_id' => 1, 'capacity' => 1, 'seats_available' => 1,
        ]);
        $start = microtime(true) + 3;

        $book = static function (User $user) use ($events, $start) {
            foreach ($events as $i => $event) {
                // Los 2 procesos llegan a cada evento en el mismo instante
                while (microtime(true) < $start + $i / 4) {
                    usleep(100);
                }
                rescue(fn () => app(CreateBookingAction::class)($user, $event->fresh()), report: false);
            }
        };

        Concurrency::run([
            static fn () => $book($first),
            static fn () => $book($second),
        ]);

        $total = Booking::whereBelongsTo($events)->count();
        $this->info("Plazas: 10. Reservas: {$total}.");
    }
}
