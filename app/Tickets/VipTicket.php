<?php

declare(strict_types=1);

namespace App\Tickets;

class VipTicket extends Ticket
{
    private const PRICE_MULTIPLIER = 2.0;

    public function getType(): string
    {
        return 'vip';
    }

    public function getLabel(): string
    {
        return 'VIP';
    }

    public function getDescription(): string
    {
        return 'Locuri în primele rânduri și acces în zona lounge.';
    }

    public function getPrice(): float
    {
        return $this->roundPrice($this->basePrice * self::PRICE_MULTIPLIER);
    }
}