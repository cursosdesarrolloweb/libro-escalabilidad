<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/** Escribe al final de cada página cuánto ha tardado y cuántas consultas ha ejecutado. */
class ShowPageStats
{
    public function handle(Request $request, Closure $next): Response
    {
        $queries = 0;
        DB::listen(function () use (&$queries) {
            $queries++;
        });

        $response = $next($request);
        $content = $response->getContent();

        if (is_string($content) && str_contains($content, '<!-- stats -->')) {
            $milliseconds = round((microtime(true) - $request->server('REQUEST_TIME_FLOAT')) * 1000);
            $response->setContent(str_replace(
                '<!-- stats -->',
                "Tiempo: {$milliseconds} ms. Consultas: {$queries}.",
                $content,
            ));
        }

        return $response;
    }
}
