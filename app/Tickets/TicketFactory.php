<?php

declare(strict_types=1);

namespace App\Tickets;

use InvalidArgumentException;

/**
 * Creeaza obiectul de bilet potrivit pentru un tip primit ca text (ex: din formular).
 */
class TicketFactory
{
    private const TYPES = [
        'standard' => StandardTicket::class,
        'vip' => VipTicket::class,
        'student' => StudentTicket::class,
    ];

    public static function create(string $type, float $basePrice): TicketInterface
    {
        $class = self::TYPES[$type] ?? null;

        if ($class === null) {
            throw new InvalidArgumentException('Tip de bilet necunoscut: ' . $type);
        }

        return new $class($basePrice);
    }

    /**
     * Toate tipurile de bilet pentru un eveniment, ca sa le afisam in formularul de cumparare.
     *
     * @return TicketInterface[]
     */
    public static function all(float $basePrice): array
    {
        return array_map(
            fn (string $type) => self::create($type, $basePrice),
            array_keys(self::TYPES)
        );
    }
}