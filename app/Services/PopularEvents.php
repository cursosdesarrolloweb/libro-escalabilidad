<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;

class PopularEvents
{
    private const KEY = 'events.popular';

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        $lock = Cache::lock(self::KEY.':lock', 10);

        try {
            return Cache::get(self::KEY) ?? $lock->block(3, fn () =>
                Cache::remember(self::KEY, 3600,
                    fn () => $this->query()));
        } catch (LockTimeoutException) {
            return Cache::get(self::KEY, []);
        }
    }

    public function forget(): void
    {
        Cache::forget(self::KEY);
    }

    public function refresh(): void
    {
        Cache::put(self::KEY, $this->query(), 3600);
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
