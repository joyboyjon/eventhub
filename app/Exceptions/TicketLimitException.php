<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Utilizatorul a atins numarul maxim de bilete pentru acelasi eveniment.
 */
class TicketLimitException extends TicketException
{
    public function __construct(int $limit)
    {
        parent::__construct('Poți avea maximum ' . $limit . ' bilete active la același eveniment.');
    }
}