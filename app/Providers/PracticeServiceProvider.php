<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Exception\TransportException;

/** Los correos se escriben en el log. Cada uno tarda 0,2 segundos, como con un servidor de correo de verdad. */
class PracticeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningUnitTests()) {
            return;
        }

        Event::listen(function (MessageSending $event): void {
            usleep(200_000);

            if (trim((string) @file_get_contents(storage_path('services/mail'))) === 'error') {
                throw new TransportException('El servidor de correo no responde');
            }
        });
    }
}
