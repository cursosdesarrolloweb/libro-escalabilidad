<?php

namespace App\Exceptions;

use App\Models\Event;
use RuntimeException;

class EventSoldOutException extends RuntimeException
{
    public function __construct(public readonly Event $event)
    {
        parent::__construct('Ya no quedan plazas en este evento.');
    }
}
