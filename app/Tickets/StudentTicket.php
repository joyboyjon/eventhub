<?php

declare(strict_types=1);

namespace App\Tickets;

class StudentTicket extends Ticket
{
    private const DISCOUNT = 0.5;

    public function getType(): string
    {
        return 'student';
    }

    public function getLabel(): string
    {
        return 'Student';
    }

    public function getDescription(): string
    {
        return 'Reducere de 50%. Se prezintă legitimația de student la intrare.';
    }

    public function getPrice(): float
    {
        return $this->roundPrice($this->basePrice * (1 - self::DISCOUNT));
    }
}