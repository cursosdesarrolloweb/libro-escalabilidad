<?php

// El servicio de pagos y el de la previsión del tiempo, para practicar. El comando «php artisan services» cambia cómo responden:
//
//   ok        responden bien
//   slow      tardan 2 segundos
//   rejected  el banco rechaza la tarjeta: 402
//   error     tienen un error: 503
//   silent    no hacen nada y no responden
//   lost      cobran, pero la respuesta no llega
//
// Con la misma cabecera Idempotency-Key no cobran otra vez: responden con los datos del primer cobro.

$folder = __DIR__.'/../../storage/services';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$service = $path === '/forecast' ? 'weather' : 'payments';
$mode = trim((string) @file_get_contents("{$folder}/{$service}")) ?: 'ok';

file_put_contents("{$folder}/{$service}.calls", '.', FILE_APPEND | LOCK_EX);

function respond(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    exit(json_encode($data));
}

if ($mode === 'slow') {
    sleep(2);
} elseif ($mode === 'silent') {
    sleep(60);
    respond(504, ['message' => 'Sin respuesta']);
} elseif ($mode === 'error') {
    respond(503, ['message' => 'El servicio no funciona']);
}

if ($service === 'weather') {
    respond(200, ['summary' => 'Soleado, 21 grados']);
}

if ($mode === 'rejected') {
    respond(402, ['message' => 'El banco ha rechazado la tarjeta']);
}

$file = fopen("{$folder}/charges.csv", 'c+');
flock($file, LOCK_EX);
$charges = [];
while ($row = fgetcsv($file, escape: '')) {
    $charges[$row[0]] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = basename($path);
    // Los pagos de los datos de ejemplo no están en este servicio: responde con el importe que recibe
    respond(200, ['id' => $id, 'amount' => (int) ($charges[$id][1] ?? $_GET['amount'] ?? 0)]);
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$key = $_SERVER['HTTP_IDEMPOTENCY_KEY'] ?? '';
$charge = null;
foreach ($charges as $row) {
    if ($key !== '' && $row[2] === $key) {
        $charge = $row;
    }
}

if ($charge === null) {
    $charge = ['ch_'.bin2hex(random_bytes(6)), $data['amount'] ?? 0, $key];
    fputcsv($file, $charge, escape: '');
}
flock($file, LOCK_UN);

if ($mode === 'lost') {
    sleep(60);
}

respond(201, ['id' => $charge[0], 'amount' => (int) $charge[1]]);
