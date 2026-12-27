<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/** Cambia cómo responden los servicios de prueba y cuenta los cobros. */
class Services extends Command
{
    private const MODES = ['ok', 'slow', 'rejected', 'error', 'silent', 'lost'];

    protected $signature = 'services
        {service? : payments, weather o mail}
        {mode? : ok, slow, rejected, error, silent o lost}
        {--reset : Vuelve al principio y borra los cobros}';

    protected $description = 'Cambia cómo responden los servicios de prueba';

    public function handle(): int
    {
        $folder = storage_path('services');
        $services = ['payments', 'weather', 'mail'];

        if ($this->option('reset')) {
            array_map(unlink(...), glob("{$folder}/*") ?: []);
        }

        if ($this->argument('service')) {
            if (! in_array($this->argument('service'), $services, true)
                || ! in_array($this->argument('mode'), self::MODES, true)) {
                $this->error('Ejemplo: php artisan services payments slow');

                return self::FAILURE;
            }

            file_put_contents("{$folder}/{$this->argument('service')}", $this->argument('mode'));
        }

        foreach ($services as $service) {
            $this->line("{$service}: ".(@file_get_contents("{$folder}/{$service}") ?: 'ok'));
        }

        $calls = @filesize("{$folder}/payments.calls") ?: 0;
        $charges = count(@file("{$folder}/charges.csv") ?: []);
        $this->info("Peticiones al servicio de pagos: {$calls}. Cobros: {$charges}.");

        return self::SUCCESS;
    }
}
