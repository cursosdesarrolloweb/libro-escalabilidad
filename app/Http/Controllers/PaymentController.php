<?php

namespace App\Http\Controllers;

use App\Actions\PayBookingAction;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        return view('payments.create', [
            'booking' => $booking->load('event'),
            'payment' => $booking->payments()->latest('id')->first(),
        ]);
    }

    public function store(
        Request $request, Booking $booking, PayBookingAction $payBooking,
    ): RedirectResponse {
        abort_unless($booking->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'idempotency_key' => ['required', 'uuid'],
        ]);

        $payBooking($booking, $data['idempotency_key']);

        return redirect()->route('payments.create', $booking);
    }
}
