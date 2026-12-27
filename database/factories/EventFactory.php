<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organizer_id' => User::factory(),
            'name' => 'Concierto de jazz',
            'description' => 'Un concierto de prueba.',
            'city' => 'Valencia',
            'starts_at' => now()->addMonth(),
            'price' => 2500,
            'capacity' => 10,
            'seats_available' => 10,
        ];
    }
}
