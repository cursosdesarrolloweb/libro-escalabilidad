<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\PopularEvents;
use App\Services\WeatherForecast;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('events.index', [
            'events' => Event::where('starts_at', '>', now())
                ->orderBy('starts_at')
                ->limit(20)
                ->get(),
        ]);
    }

    public function popular(PopularEvents $popular): View
    {
        return view('events.popular', ['events' => $popular->all()]);
    }

    public function show(Event $event, WeatherForecast $weather): View
    {
        return view('events.show', [
            'event' => $event,
            'forecast' => $weather->summary($event),
        ]);
    }
}
