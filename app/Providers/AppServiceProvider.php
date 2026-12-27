<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Mail\Message;
use Illuminate\Queue\Events\QueueBusy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('viewAdmin', fn (User $user) => in_array(
            $user->email, ['usuario1@example.com'],
        ));

        Gate::define('viewPulse', fn (User $user) =>
            $user->can('viewAdmin'));

        Event::listen(function (QueueBusy $event) {
            $key = "queue-busy.{$event->queue}";

            if (Cache::add($key, true, 1800)) {
                Mail::raw(
                    "Hay {$event->size} jobs en la cola {$event->queue}.",
                    fn (Message $message) => $message
                        ->subject('Una cola está creciendo')
                        ->to('usuario1@example.com'),
                );
            }
        });
    }
}
