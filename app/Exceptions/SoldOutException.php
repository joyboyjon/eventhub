<?php

declare(strict_types=1);

namespace App\Exceptions;

/**
 * Nu mai sunt locuri libere la eveniment.
 */
class SoldOutException extends TicketException
{
    public function __construct(string $message = 'Ne pare rău, toate locurile la acest eveniment au fost ocupate.')
    {
        parent::__construct($message);
    }
}