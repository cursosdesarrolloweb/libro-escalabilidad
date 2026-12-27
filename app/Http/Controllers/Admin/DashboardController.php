<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $from = now()->subDays(30);

        return view('admin.dashboard', [
            'bookings' => Booking::where('created_at', '>=', $from)
                ->count(),
            'revenue' => Payment::where('status', PaymentStatus::Completed)
                ->where('created_at', '>=', $from)
                ->sum('amount'),
            'cities' => Cache::remember('payments.by_city', 3600,
                fn () => $this->revenueByCity()),
        ]);
    }

    /** @return array<string, int> */
    private function revenueByCity(): array
    {
        return Payment::query()
            ->join('bookings', 'bookings.id', '=', 'booking_id')
            ->join('events', 'events.id', '=', 'event_id')
            ->where('payments.status', PaymentStatus::Completed)
            ->groupBy('city')
            ->selectRaw('city, sum(amount) as total')
            ->pluck('total', 'city')
            ->map(fn ($total) => (int) $total)
            ->all();
    }
}
