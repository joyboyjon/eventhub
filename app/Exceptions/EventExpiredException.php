<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Evenimentul a avut deja loc.
 */
class EventExpiredException extends TicketException
{
    public function __construct(string $message = 'Evenimentul a avut deja loc, nu mai poți cumpăra bilete.')
    {
        parent::__construct($message);
    }
}