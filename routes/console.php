<?php

use App\Actions\ChargePaymentAction;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Jobs\AddToGuestList;
use App\Jobs\CheckPayment;
use App\Jobs\SendReminders;
use App\Mail\Newsletter;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\User;
use App\Services\PopularEvents;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schedule;

Artisan::command('newsletter:send {count=100}', function (int $count) {
    User::limit($count)->get()
        ->each(fn (User $user) => Mail::to($user)->queue(new Newsletter));
})->purpose('Envía el boletín a los primeros usuarios');

Artisan::command('reminders:send {event}', function (int $event) {
    SendReminders::dispatch(Event::findOrFail($event));
})->purpose('Envía un recordatorio a los asistentes de un evento');

Artisan::command('guests:add {event} {count=100}', function (int $event, int $count) {
    Booking::where('event_id', $event)
        ->where('status', BookingStatus::Confirmed)
        ->limit($count)
        ->get()
        ->each(fn (Booking $booking) => AddToGuestList::dispatch($booking));
})->purpose('Añade asistentes a la lista de invitados de un evento');

Artisan::command('payments:check {count=200}', function (int $count) {
    Payment::where('status', PaymentStatus::Completed)
        ->limit($count)
        ->get()
        ->each(fn (Payment $payment) => CheckPayment::dispatch($payment));
})->purpose('Comprueba el importe de los primeros pagos');

Schedule::command('model:prune')->dailyAt('04:00');

Schedule::call(fn (PopularEvents $popular) => $popular->refresh())
    ->everyTenMinutes();

Artisan::command('payments:finish', function (
    ChargePaymentAction $chargePayment,
) {
    Payment::where('status', PaymentStatus::Pending)
        ->whereNotNull('idempotency_key')
        ->whereBetween('created_at', [
            now()->subHours(20), now()->subMinutes(5),
        ])
        ->eachById(fn ($payment) => $chargePayment($payment));
})->purpose('Termina los pagos que se han quedado pendientes');

Schedule::command('payments:finish')
    ->everyFiveMinutes()->withoutOverlapping(60);

Schedule::command('queue:monitor default --max=100')
    ->everyMinute();
Schedule::command('queue:monitor low --max=5000')
    ->everyMinute();
