<?php

namespace App\Console\Commands;

use App\Actions\MoveBookingAction;
use App\Models\Event;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Concurrency;

/** 2 personas cambian a la vez su reserva: una, del sábado al domingo y la otra, del domingo al sábado. */
class SwapBookings extends Command
{
    protected $signature = 'bookings:swap';

    protected $description = '2 personas cambian a la vez su reserva por la de otro día, 10 veces';

    public function handle(): void
    {
        [$first, $second] = User::factory(2)->create();
        $pairs = collect(range(1, 10))->map(function () use ($first, $second) {
            [$saturday, $sunday] = Event::factory(2)->create(['organizer_id' => 1]);

            return [
                [$saturday->bookings()->create(['user_id' => $first->id, 'status' => 'confirmed']), $sunday],
                [$sunday->bookings()->create(['user_id' => $second->id, 'status' => 'confirmed']), $saturday],
            ];
        });
        $start = microtime(true) + 3;

        $move = static function (int $person) use ($pairs, $start) {
            $errors = 0;
            foreach ($pairs as $i => $pair) {
                [$booking, $newEvent] = $pair[$person];
                // Los 2 procesos empiezan cada cambio en el mismo instante
                while (microtime(true) < $start + $i / 4) {
                    usleep(100);
                }
                try {
                    app(MoveBookingAction::class)($booking, $newEvent);
                } catch (QueryException) {
                    $errors++;
                }
            }

            return $errors;
        };

        $errors = Concurrency::run([
            static fn () => $move(0),
            static fn () => $move(1),
        ]);

        $this->info('Cambios: 20. Errores: '.array_sum($errors).'.');
    }
}
