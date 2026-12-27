<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory, MassPrunable;

    protected $fillable = ['event_id', 'user_id', 'status', 'notes', 'reminded_at'];

    protected function casts(): array
    {
        return ['status' => BookingStatus::class];
    }

    /** @return Builder<Booking> */
    public function prunable(): Builder
    {
        $events = Event::where('starts_at', '<', now())->pluck('id');

        return static::where('status', BookingStatus::Pending)
            ->whereIn('event_id', $events)
            ->whereDoesntHave('payments');
    }

    /** @return BelongsTo<Event, $this> */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Payment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
