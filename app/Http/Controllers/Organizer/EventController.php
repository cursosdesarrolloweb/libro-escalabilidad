<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Jobs\ExportAttendees;
use App\Models\Event;
use App\Services\PopularEvents;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        return view('organizer.events.index', [
            'events' => Event::where('organizer_id', $request->user()->id)
                ->orWhere('id', 3500)
                ->latest('starts_at')
                ->limit(20)
                ->get(),
        ]);
    }

    public function edit(Event $event): View
    {
        return view('organizer.events.edit', ['event' => $event]);
    }

    public function update(
        Request $request, Event $event, PopularEvents $popular,
    ): RedirectResponse {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'version' => ['required', 'integer'],
        ]);

        $saved = DB::transaction(function () use ($event, $data) {
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($event->version !== (int) $data['version']) {
                return false;
            }

            $data['version'] = $event->version + 1;

            return $event->update($data);
        });

        if (! $saved) {
            return back()->withInput()->withErrors([
                'version' => 'Alguien ha cambiado este evento.',
            ]);
        }

        $popular->forget();

        return back()->with('status', 'Los cambios se han guardado.');
    }

    public function attendees(Event $event): View
    {
        return view('organizer.events.attendees', [
            'event' => $event,
            'bookings' => $event->bookings()
                ->with('user')
                ->oldest()
                ->paginate(50),
        ]);
    }

    public function export(Event $event): RedirectResponse
    {
        ExportAttendees::dispatch($event);

        return back()->with('status', 'Te enviaremos la lista por correo.');
    }
}
