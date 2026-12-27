<?php

namespace App\Http\Controllers;

use App\Actions\CreateBookingAction;
use App\Actions\MoveBookingAction;
use App\Exceptions\EventSoldOutException;
use App\Exceptions\PendingLimitException;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        return view('bookings.index', [
            'bookings' => $request->user()->bookings()
                ->with('event')
                ->latest('id')
                ->limit(50)
                ->get(),
        ]);
    }

    public function store(
        Request $request, Event $event, CreateBookingAction $createBooking,
    ): RedirectResponse {
        try {
            $createBooking($request->user(), $event);
        } catch (EventSoldOutException|PendingLimitException $exception) {
            return back()->withErrors($exception->getMessage());
        }

        return redirect()->route('bookings.index')
            ->with('status', 'Tu plaza está reservada. Falta el pago.');
    }

    public function move(
        Request $request, Booking $booking, MoveBookingAction $moveBooking,
    ): RedirectResponse {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $data = $request->validate(['event_id' => ['required', 'exists:events,id']]);

        try {
            $moveBooking($booking, Event::findOrFail($data['event_id']));
        } catch (EventSoldOutException $exception) {
            return back()->withErrors($exception->getMessage());
        }

        return back()->with('status', 'Hemos cambiado tu reserva.');
    }
}
