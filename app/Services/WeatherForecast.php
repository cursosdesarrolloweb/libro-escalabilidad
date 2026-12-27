<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Http;

class WeatherForecast
{
    public function summary(Event $event): string
    {
        return Http::get(config('services.weather.url'), [
            'city' => $event->city,
            'date' => $event->starts_at->toDateString(),
        ])->throw()->json('summary');
    }
}
