<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::with(['event', 'user'])
                ->where('status', BookingStatus::Pending)
                ->oldest()
                ->paginate(50),
        ]);
    }

    public function history(): View
    {
        return view('admin.bookings.history', [
            'bookings' => Booking::with(['event', 'user'])
                ->latest('id')
                ->paginate(50),
        ]);
    }

    public function yesterday(): View
    {
        $total = Booking::where('created_at', '>=', today()->subDay())
            ->where('created_at', '<', today())
            ->count();

        return view('admin.bookings.yesterday', ['total' => $total]);
    }

    public function notes(Request $request): View
    {
        $text = $request->string('q')->trim()->toString();

        $bookings = Booking::with(['event', 'user'])
            ->where('notes', 'like', '%'.$text.'%')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.bookings.notes', ['bookings' => $bookings]);
    }
}
