<?php

use App\Models\Event;
use App\Models\User;
use App\Services\PopularEvents;

beforeEach(function () {
    $this->event = Event::factory()->create();
    $this->update = fn (array $data) => $this->actingAs($this->event->organizer)
        ->put("/organizer/events/{$this->event->id}", [
            'name' => 'Taller de cerámica', 'city' => 'Sevilla',
            'description' => 'Para principiantes.', ...$data,
        ]);
});

test('no sobrescribe los cambios de otra persona', function () {
    ($this->update)(['name' => 'Taller de barro', 'version' => 1])
        ->assertSessionHasNoErrors();
    ($this->update)(['city' => 'Cádiz', 'version' => 1])
        ->assertSessionHasErrors('version');

    expect($this->event->fresh())
        ->name->toBe('Taller de barro')
        ->city->toBe('Sevilla');
});

test('los eventos más reservados muestran la ciudad nueva', function () {
    app(PopularEvents::class)->all();

    ($this->update)(['city' => 'Cádiz', 'version' => 1]);

    expect(app(PopularEvents::class)->all()[0]['city'])->toBe('Cádiz');
});

test('otra persona no edita el evento', function () {
    $this->actingAs(User::factory()->create())
        ->get("/organizer/events/{$this->event->id}/edit")
        ->assertForbidden();
});
