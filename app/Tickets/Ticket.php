<?php

declare(strict_types=1);

namespace App\Tickets;

use InvalidArgumentException;

/**
 * Clasa de baza pentru toate biletele. Pastreaza pretul de baza al evenimentului;
 * fiecare subclasa decide singura cum isi calculeaza pretul final.
 */
abstract class Ticket implements TicketInterface
{
    public function __construct(protected float $basePrice)
    {
        if ($basePrice < 0) {
            throw new InvalidArgumentException('Prețul de bază nu poate fi negativ.');
        }
    }

    public function getBasePrice(): float
    {
        return $this->basePrice;
    }

    /**
     * Rotunjim la 2 zecimale, ca sa nu apara preturi de genul 33.333333.
     */
    protected function roundPrice(float $price): float
    {
        return round($price, 2);
    }
}