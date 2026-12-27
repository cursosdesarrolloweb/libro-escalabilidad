<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /** El organizador y el equipo de la web gestionan el evento. */
    public function manage(User $user, Event $event): bool
    {
        return $event->organizer_id === $user->id || $user->can('viewAdmin');
    }
}
