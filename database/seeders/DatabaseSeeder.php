<?php

namespace Database\Seeders;

use Closure;
use Illuminate\Database\Seeder;
use PDO;
use Pdo\Mysql;

/**
 * Crea 100.000 usuarios, 5.000 eventos, 2 millones de reservas y sus pagos.
 *
 * No hay nada al azar: el método number() devuelve siempre lo mismo para los mismos valores. Solo cambian las fechas,
 * que se calculan a partir del día en el que se ejecuta. Los datos se escriben en archivos y MySQL los carga de una vez.
 */
class DatabaseSeeder extends Seeder
{
    private const USERS = 100_000;

    private const ORGANIZERS = 200;

    private const EVENTS = 5_000;

    private const BOOKINGS = 2_000_000;

    /** El evento muy grande, un festival que se celebra dentro de 3 meses. */
    private const FESTIVAL = 3_500;

    private const FESTIVAL_BOOKINGS = 60_000;

    private const DAY = 86_400;

    private const CITIES = ['Madrid', 'Barcelona', 'Valencia', 'Sevilla', 'Zaragoza', 'Málaga', 'Murcia', 'Bilbao', 'Alicante', 'Córdoba', 'Valladolid', 'Vigo'];

    private const TYPES = ['Concierto de jazz', 'Taller de cerámica', 'Obra de teatro', 'Curso de fotografía', 'Cata de vinos', 'Charla sobre PHP', 'Concierto de rock', 'Ruta guiada', 'Monólogo', 'Taller de cocina', 'Festival de cine', 'Carrera popular', 'Exposición de pintura', 'Encuentro de lectores'];

    /** Lo que escribe el asistente y cuántas de cada 10.000 notas lo dicen. */
    private const NOTES = [
        'Una persona del grupo utiliza perro guía' => 12,
        'Necesito el programa en braille' => 5,
        'Necesitaría un intérprete de lengua de signos' => 25,
        'Voy en silla de ruedas y necesito un acceso sin escalones' => 300,
        'Tengo intolerancia al gluten' => 700,
        'Tengo alergia a los frutos secos' => 600,
        'Soy vegetariana' => 500,
        'Llevo un carrito de bebé' => 400,
        'Necesito una factura a nombre de la empresa' => 900,
        'Nos gustaría sentarnos juntos' => 1800,
        'Llegaré unos minutos tarde' => 1500,
        '¿Hay aparcamiento cerca?' => 1300,
        'Es un regalo de cumpleaños' => 1000,
        'Pagaré la reserva mañana' => 958,
    ];

    private const ENDINGS = ['', '. Gracias', '. Muchas gracias por la organización', '. Somos %d personas', '. Vamos con %d amigos', '. Podéis llamarme si hace falta', '. Mi reserva anterior era de otro evento', '. Lo comenté también por correo'];

    private int $today;

    private PDO $pdo;

    public function run(): void
    {
        ini_set('memory_limit', '1G');

        $this->today = now('UTC')->startOfDay()->getTimestamp();
        $this->pdo = $this->connect();

        $bookings = $this->bookingsPerEvent();

        $this->createUsers();
        $this->createEvents($bookings);
        $this->createBookings($bookings);

        foreach (['users', 'events', 'bookings', 'payments'] as $table) {
            $this->pdo->query("ANALYZE TABLE {$table}")->fetchAll();
        }
    }

    private function connect(): PDO
    {
        $config = config('database.connections.mysql');
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4",
            $config['username'],
            $config['password'],
            [Mysql::ATTR_LOCAL_INFILE => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
        $pdo->exec("SET unique_checks = 0, foreign_key_checks = 0, time_zone = '+00:00'");

        return $pdo;
    }

    /** Un número de 32 bits que solo depende de los 2 valores que recibe. */
    private static function number(int $n, int $salt): int
    {
        $x = ($n * 2_654_435_761 + $salt * 40_503) & 0xFFFFFFFF;
        $x = (($x ^ ($x >> 16)) * 0x45D9F3B) & 0xFFFFFFFF;
        $x = (($x ^ ($x >> 16)) * 0x45D9F3B) & 0xFFFFFFFF;

        return $x ^ ($x >> 16);
    }

    /** Los eventos se reparten en 2 años y empiezan por la tarde. */
    private function startsAt(int $event): int
    {
        if ($event === self::FESTIVAL) {
            return $this->today + 90 * self::DAY + 18 * 3600;
        }

        $day = intdiv(($event - 1) * 700, self::EVENTS) + self::number($event, 1) % 15;

        return $this->today + ($day - 425) * self::DAY + (16 + self::number($event, 2) % 6) * 3600;
    }

    /** Las reservas se abren 300 días antes de cada evento. */
    private function opensAt(int $event): int
    {
        return $this->startsAt($event) - 300 * self::DAY;
    }

    private static function price(int $event): int
    {
        return 500 + (self::number($event, 4) % 40) * 250;
    }

    /** @return array<int, int> */
    private function bookingsPerEvent(): array
    {
        $weights = [];
        for ($event = 1; $event <= self::EVENTS; $event++) {
            $open = min($this->startsAt($event), $this->today) - $this->opensAt($event);
            $weights[$event] = $event === self::FESTIVAL
                ? 0
                : max(0.02, $open / (300 * self::DAY)) * (700 + self::number($event, 3) % 601);
        }

        $total = self::BOOKINGS - self::FESTIVAL_BOOKINGS;
        $sum = array_sum($weights);
        $bookings = array_map(fn ($weight) => (int) floor($weight * $total / $sum), $weights);

        for ($event = 1, $left = $total - array_sum($bookings); $left > 0; $event++) {
            if ($event !== self::FESTIVAL) {
                $bookings[$event]++;
                $left--;
            }
        }

        $bookings[self::FESTIVAL] = self::FESTIVAL_BOOKINGS;

        return $bookings;
    }

    private function createUsers(): void
    {
        // La contraseña es «password»
        $password = '$2y$12$hEh5QET/pPjc761MrdaHYuxmCl8o/gfxdMWk8sqYtLd2lnjqpU29K';
        $start = $this->today - 760 * self::DAY;

        $this->load('users', 'name, email, email_verified_at, password, created_at, updated_at', function ($file) use ($password, $start) {
            for ($user = 1; $user <= self::USERS; $user++) {
                $date = gmdate('Y-m-d H:i:s', $start + $user * 60);
                fwrite($file, "Usuario {$user}\tusuario{$user}@example.com\t{$date}\t{$password}\t{$date}\t{$date}\n");
            }
        });
    }

    /** @param array<int, int> $bookings */
    private function createEvents(array $bookings): void
    {
        $this->load('events', 'organizer_id, name, description, city, starts_at, price, capacity, seats_available, created_at, updated_at', function ($file) use ($bookings) {
            for ($event = 1; $event <= self::EVENTS; $event++) {
                $city = self::CITIES[self::number($event, 5) % 12];
                $type = $event === self::FESTIVAL ? 'Festival de verano' : self::TYPES[self::number($event, 6) % 14];
                $startsAt = $this->startsAt($event);

                // Uno de cada 10 eventos ya celebrados se completó. Los demás tienen entre un 5 y un 60 % más de plazas.
                $soldOut = self::number($event, 7) % 10 === 0 && $startsAt < $this->today;
                $capacity = $soldOut || $bookings[$event] === 0
                    ? max(10, $bookings[$event])
                    : 10 * (int) ceil($bookings[$event] * (105 + self::number($event, 8) % 56) / 1000);

                $description = "{$type} en {$city}. Las puertas se abren 30 minutos antes. "
                    .str_repeat('Consulta con la organización cualquier duda sobre el acceso, el horario o los servicios del recinto. ', 1 + self::number($event, 9) % 4);
                $createdAt = gmdate('Y-m-d H:i:s', $this->opensAt($event) - self::DAY);

                fwrite($file, implode("\t", [
                    1 + self::number($event, 13) % self::ORGANIZERS,
                    "{$type} en {$city} ({$event})",
                    trim($description),
                    $city,
                    gmdate('Y-m-d H:i:s', $startsAt),
                    self::price($event),
                    $capacity,
                    $capacity - $bookings[$event],
                    $createdAt,
                    $createdAt,
                ])."\n");
            }
        });
    }

    /** @param array<int, int> $bookings */
    private function createBookings(array $bookings): void
    {
        // Cada reserva es un número con su segundo, su evento y su posición. Al ordenarlos, los id siguen el orden de las fechas.
        $origin = $this->today - 730 * self::DAY;
        $order = [];
        foreach ($bookings as $event => $total) {
            $opensAt = $this->opensAt($event);
            $window = min($this->startsAt($event), $this->today) - $opensAt;
            for ($i = 0; $i < $total; $i++) {
                $second = $opensAt - $origin + self::number($event * 65_536 + $i, 20) % $window;
                $order[] = ($second << 29) | ($event << 16) | $i;
            }
        }
        sort($order);

        $notes = [];
        foreach (self::NOTES as $text => $times) {
            array_push($notes, ...array_fill(0, $times, $text));
        }

        // Con un paso sin divisores comunes con 100.000, nadie reserva 2 veces en el mismo evento.
        $first = $step = $price = [];
        for ($event = 1; $event <= self::EVENTS; $event++) {
            $first[$event] = self::number($event, 21) % self::USERS;
            $step[$event] = 10 * (self::number($event, 22) % 9_999) + [1, 3, 7, 9][self::number($event, 23) % 4];
            $price[$event] = self::price($event);
        }

        $payments = fopen($paymentsPath = tempnam(sys_get_temp_dir(), 'payments'), 'w');

        $this->load('bookings', 'event_id, user_id, status, notes, created_at, updated_at', function ($file) use ($order, $origin, $notes, $first, $step, $price, $payments) {
            $payment = 0;
            $reviewed = $this->today - 365 * self::DAY;

            foreach ($order as $index => $value) {
                $id = $index + 1;
                $position = $value & 0xFFFF;
                $event = ($value >> 16) & 0x1FFF;
                $second = $origin + ($value >> 29);
                $user = ($first[$event] + $position * $step[$event]) % self::USERS + 1;
                $createdAt = gmdate('Y-m-d H:i:s', $second);

                // El 5 % está pendiente de pago, todas del último año
                $pending = $second >= $reviewed && self::number($id, 30) % 1000 < 77;
                $status = $pending ? 'pending' : 'confirmed';
                $updatedAt = $pending ? $createdAt : gmdate('Y-m-d H:i:s', $second + 60);

                // El 15 % tiene una nota
                $note = '\N';
                if (self::number($id, 31) % 100 < 15) {
                    $note = $notes[self::number($id, 32) % 10_000];
                    $ending = sprintf(self::ENDINGS[self::number($id, 33) % 8], 2 + self::number($id, 34) % 8);
                    $note .= str_ends_with($note, '?') ? ltrim($ending, '.') : $ending;
                }

                fwrite($file, "{$event}\t{$user}\t{$status}\t{$note}\t{$createdAt}\t{$updatedAt}\n");

                if (! $pending) {
                    $payment++;
                    $charge = 'ch_'.str_pad((string) $payment, 10, '0', STR_PAD_LEFT);
                    fwrite($payments, "{$id}\t{$price[$event]}\tcompleted\t{$charge}\t{$updatedAt}\t{$updatedAt}\n");
                }
            }
        });

        fclose($payments);
        $this->loadFile('payments', 'booking_id, amount, status, gateway_id, created_at, updated_at', $paymentsPath);
    }

    private function load(string $table, string $columns, Closure $write): void
    {
        $file = fopen($path = tempnam(sys_get_temp_dir(), $table), 'w');
        $write($file);
        fclose($file);
        $this->loadFile($table, $columns, $path);
    }

    private function loadFile(string $table, string $columns, string $path): void
    {
        $this->pdo->exec("LOAD DATA LOCAL INFILE '{$path}' INTO TABLE {$table} CHARACTER SET utf8mb4 ({$columns})");
        unlink($path);
        $this->command->info("{$table}: listo");
    }
}
