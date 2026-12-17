<?php

declare(strict_types=1);

namespace App\Tickets;

class StandardTicket extends Ticket
{
    public function getType(): string
    {
        return 'standard';
    }

    public function getLabel(): string
    {
        return 'Standard';
    }

    public function getDescription(): string
    {
        return 'Acces general la eveniment.';
    }

    public function getPrice(): float
    {
        return $this->roundPrice($this->basePrice);
    }
}