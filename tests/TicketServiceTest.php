<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\EventExpiredException;
use App\Exceptions\SoldOutException;
use App\Exceptions\TicketException;
use App\Exceptions\TicketLimitException;
use App\Services\TicketService;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * Testeaza regulile de business pentru cumpararea si anularea biletelor.
 * Folosim o data fixa ("acum" = 20.12.2026, 12:00), ca testele sa dea mereu acelasi rezultat.
 */
#[TestDox('Regulile pentru cumpararea si anularea biletelor')]
class TicketServiceTest extends TestCase
{
    private TicketService $service;
    private DateTimeImmutable $now;

    protected function setUp(): void
    {
        $this->service = new TicketService();
        $this->now = new DateTimeImmutable('2026-12-20 12:00:00');
    }

    #[TestDox('Se poate cumpara cand mai sunt locuri libere')]
    public function testPurchaseIsAllowedWhenSeatsAreAvailable(): void
    {
        $this->expectNotToPerformAssertions();

        $this->service->assertCanPurchase($this->event(), 0, $this->now);
    }

    #[TestDox('Eveniment fara locuri libere: SoldOutException')]
    public function testSoldOutEventThrowsSoldOutException(): void
    {
        $this->expectException(SoldOutException::class);

        $this->service->assertCanPurchase($this->event(['tickets_sold' => 100]), 0, $this->now);
    }

    #[TestDox('Eveniment care a trecut: EventExpiredException')]
    public function testPastEventThrowsEventExpiredException(): void
    {
        $this->expectException(EventExpiredException::class);

        $this->service->assertCanPurchase($this->event(['event_date' => '2026-12-19 20:00:00']), 0, $this->now);
    }

    #[TestDox('Un eveniment care incepe chiar acum conteaza ca expirat')]
    public function testEventStartingRightNowCountsAsExpired(): void
    {
        $this->expectException(EventExpiredException::class);

        $this->service->assertCanPurchase($this->event(['event_date' => '2026-12-20 12:00:00']), 0, $this->now);
    }

    #[TestDox('Daca evenimentul e si trecut si plin, se raporteaza ca expirat')]
    public function testExpiredIsReportedBeforeSoldOut(): void
    {
        $this->expectException(EventExpiredException::class);

        $pastAndFull = $this->event(['event_date' => '2026-12-01 18:00:00', 'tickets_sold' => 100]);
        $this->service->assertCanPurchase($pastAndFull, 0, $this->now);
    }

    #[TestDox('Cu 4 bilete active, utilizatorul mai poate cumpara')]
    public function testUserBelowTheLimitCanStillBuy(): void
    {
        $this->expectNotToPerformAssertions();

        $this->service->assertCanPurchase($this->event(), TicketService::MAX_TICKETS_PER_USER - 1, $this->now);
    }

    #[TestDox('Cu 5 bilete active: TicketLimitException')]
    public function testUserAtTheLimitThrowsTicketLimitException(): void
    {
        $this->expectException(TicketLimitException::class);
        $this->expectExceptionMessage('maximum 5 bilete');

        $this->service->assertCanPurchase($this->event(), TicketService::MAX_TICKETS_PER_USER, $this->now);
    }

    #[TestDox('Un bilet activ pentru un eveniment viitor se poate anula')]
    public function testActiveTicketForFutureEventCanBeCancelled(): void
    {
        $this->expectNotToPerformAssertions();

        $this->service->assertCanCancel($this->ticket(), $this->now);
    }

    #[TestDox('Un bilet deja anulat nu se poate anula din nou')]
    public function testCancelledTicketCannotBeCancelledAgain(): void
    {
        $this->expectException(TicketException::class);
        $this->expectExceptionMessage('deja anulat');

        $this->service->assertCanCancel($this->ticket(['status' => 'cancelled']), $this->now);
    }

    #[TestDox('Un bilet nu se mai poate anula dupa inceperea evenimentului')]
    public function testTicketCannotBeCancelledAfterTheEventStarted(): void
    {
        $this->expectException(EventExpiredException::class);

        $this->service->assertCanCancel($this->ticket(['event_date' => '2026-12-18 19:00:00']), $this->now);
    }

    #[TestDox('Codul biletului are formatul EVH-XXXXXX')]
    public function testGeneratedCodeHasTheExpectedFormat(): void
    {
        $this->assertMatchesRegularExpression('/^EVH-[A-HJ-NP-Z2-9]{6}$/', $this->service->generateCode());
    }

    #[TestDox('100 de coduri generate sunt toate diferite')]
    public function testGeneratedCodesAreDifferent(): void
    {
        $codes = [];
        for ($i = 0; $i < 100; $i++) {
            $codes[] = $this->service->generateCode();
        }

        $this->assertCount(100, array_unique($codes));
    }

    /**
     * Un eveniment de test: peste 5 zile, 100 de locuri, 10 vandute.
     */
    private function event(array $overrides = []): array
    {
        return $overrides + [
            'event_date' => '2026-12-25 19:00:00',
            'capacity' => 100,
            'tickets_sold' => 10,
        ];
    }

    private function ticket(array $overrides = []): array
    {
        return $overrides + [
            'status' => 'active',
            'event_date' => '2026-12-25 19:00:00',
        ];
    }
}