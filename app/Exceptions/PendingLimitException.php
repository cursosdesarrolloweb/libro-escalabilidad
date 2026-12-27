<?php

namespace App\Exceptions;

use App\Models\Event;
use RuntimeException;

class PendingLimitException extends RuntimeException
{
    public function __construct(public readonly Event $event)
    {
        parent::__construct('Hay demasiadas reservas sin pagar. Inténtalo más tarde.');
    }
}
