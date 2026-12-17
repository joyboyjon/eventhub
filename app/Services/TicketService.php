<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\EventExpiredException;
use App\Exceptions\SoldOutException;
use App\Exceptions\TicketException;
use App\Exceptions\TicketLimitException;
use DateTimeImmutable;
use DateTimeInterface;

/**
 * Regulile de business pentru bilete. Nu lucreaza cu baza de date,
 * asa ca poate fi testata usor cu PHPUnit.
 */
class TicketService
{
    public const MAX_TICKETS_PER_USER = 5;

    /** Fara caractere usor de confundat (0/O, 1/I). */
    private const CODE_CHARACTERS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const CODE_LENGTH = 6;

    /**
     * Verifica daca utilizatorul mai poate cumpara un bilet. Arunca o exceptie daca nu.
     *
     * @param array $event             evenimentul, cu event_date, capacity si tickets_sold
     * @param int   $ticketsOwnedByUser cate bilete active are deja utilizatorul la eveniment
     *
     * @throws EventExpiredException|SoldOutException|TicketLimitException
     */
    public function assertCanPurchase(array $event, int $ticketsOwnedByUser, ?DateTimeInterface $now = null): void
    {
        if ($this->hasStarted($event, $now)) {
            throw new EventExpiredException();
        }

        if ((int) $event['tickets_sold'] >= (int) $event['capacity']) {
            throw new SoldOutException();
        }

        if ($ticketsOwnedByUser >= self::MAX_TICKETS_PER_USER) {
            throw new TicketLimitException(self::MAX_TICKETS_PER_USER);
        }
    }

    /**
     * Un bilet se poate anula doar daca e activ si evenimentul nu a inceput.
     *
     * @param array $ticket biletul, cu status si event_date
     *
     * @throws TicketException
     */
    public function assertCanCancel(array $ticket, ?DateTimeInterface $now = null): void
    {
        if ($ticket['status'] !== 'active') {
            throw new TicketException('Biletul este deja anulat.');
        }

        if ($this->hasStarted($ticket, $now)) {
            throw new EventExpiredException('Nu mai poți anula biletul după începerea evenimentului.');
        }
    }

    /**
     * Cod unic de bilet, de forma EVH-7K2M9Q.
     */
    public function generateCode(): string
    {
        $code = '';
        $lastIndex = strlen(self::CODE_CHARACTERS) - 1;

        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= self::CODE_CHARACTERS[random_int(0, $lastIndex)];
        }

        return 'EVH-' . $code;
    }

    private function hasStarted(array $event, ?DateTimeInterface $now): bool
    {
        $now ??= new DateTimeImmutable();

        return new DateTimeImmutable($event['event_date']) <= $now;
    }
}