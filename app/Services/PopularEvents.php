<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Cache;

class PopularEvents
{
    private const KEY = 'events.popular';

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        return Cache::flexible(self::KEY, [600, 3600],
            fn () => $this->query(), lock: ['seconds' => 30]);
    }

    public function forget(): void
    {
        Cache::forget(self::KEY);
    }

    /** @return list<array<string, mixed>> */
    private function query(): array
    {
        return Event::select(['id', 'name', 'city'])
            ->where('starts_at', '>', now())
            ->withCount(['bookings' => fn ($query) => $query
                ->where('created_at', '>=', now()->subDays(30))])
            ->orderByDesc('bookings_count')
            ->limit(5)
            ->get()
            ->toArray();
    }
}
