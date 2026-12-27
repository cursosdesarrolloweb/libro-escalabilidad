<?php

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake(['*/forecast*' => Http::response(['summary' => 'Soleado'])]);
    $this->user = User::factory()->create(['id' => 1, 'email' => 'usuario1@example.com']);
});

test('las páginas de la web se abren', function (string $url) {
    $booking = Booking::factory()->create([
        'event_id' => Event::factory()->create(['organizer_id' => 1]),
        'user_id' => 1,
        'notes' => 'Tengo intolerancia al gluten',
        'created_at' => now()->subDay(),
    ]);
    $url = str_replace(['{event}', '{booking}'], [$booking->event_id, $booking->id], $url);

    $this->actingAs($this->user)->get($url)->assertOk();
})->with([
    '/events', '/events/popular', '/events/{event}',
    '/bookings', '/bookings/{booking}/payment',
    '/organizer/events', '/organizer/events/{event}/edit', '/organizer/events/{event}/attendees',
    '/admin', '/admin/bookings', '/admin/bookings/history', '/admin/bookings/yesterday',
    '/admin/bookings/notes?q=gluten', '/admin/users?q=usuario1',
]);

test('solo el equipo abre el panel', function () {
    $this->actingAs(User::factory()->create())->get('/admin/bookings')
        ->assertForbidden();
});

test('sin iniciar sesión, entra con el primer usuario', function () {
    $this->followingRedirects()->get('/admin/bookings')->assertOk();
    $this->assertAuthenticatedAs($this->user);
});
