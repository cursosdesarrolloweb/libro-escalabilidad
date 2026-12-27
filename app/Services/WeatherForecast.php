<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherForecast
{
    public function summary(Event $event): string
    {
        $key = "forecast.{$event->id}";
        $summary = Cache::get($key) ?? $this->fetch($event);
        Cache::add($key, $summary, $summary === '' ? 300 : 3600);

        return $summary;
    }

    private function fetch(Event $event): string
    {
        try {
            return (string) Http::connectTimeout(1)->timeout(2)
                ->get(config('services.weather.url'), [
                    'city' => $event->city,
                    'date' => $event->starts_at->toDateString(),
                ])->throw()->json('summary');
        } catch (ConnectionException|RequestException $e) {
            report($e);

            return '';
        }
    }
}
