<?php

declare(strict_types=1);

namespace App\Tickets;

/**
 * Ce trebuie sa stie orice tip de bilet: cum se numeste si cat costa.
 */
interface TicketInterface
{
    /** Codul salvat in baza de date: standard, vip sau student. */
    public function getType(): string;

    /** Numele afisat utilizatorului. */
    public function getLabel(): string;

    /** Ce include biletul. */
    public function getDescription(): string;

    /** Pretul final, calculat din pretul de baza al evenimentului. */
    public function getPrice(): float;
}