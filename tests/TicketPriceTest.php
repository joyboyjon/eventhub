<?php

declare(strict_types=1);

namespace Tests;

use App\Tickets\StandardTicket;
use App\Tickets\StudentTicket;
use App\Tickets\TicketFactory;
use App\Tickets\TicketInterface;
use App\Tickets\VipTicket;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * Testeaza calculul preturilor pentru fiecare tip de bilet si crearea biletelor prin TicketFactory.
 */
#[TestDox('Preturile biletelor')]
class TicketPriceTest extends TestCase
{
    #[TestDox('Biletul Standard costa cat pretul de baza')]
    public function testStandardTicketCostsTheBasePrice(): void
    {
        $ticket = new StandardTicket(100);

        $this->assertSame(100.0, $ticket->getPrice());
    }

    #[TestDox('Biletul VIP costa dublu fata de pretul de baza')]
    public function testVipTicketCostsDoubleTheBasePrice(): void
    {
        $ticket = new VipTicket(100);

        $this->assertSame(200.0, $ticket->getPrice());
    }

    #[TestDox('Biletul Student are 50% reducere')]
    public function testStudentTicketHasFiftyPercentDiscount(): void
    {
        $ticket = new StudentTicket(100);

        $this->assertSame(50.0, $ticket->getPrice());
    }

    #[TestDox('Pretul este rotunjit la doua zecimale')]
    public function testPriceIsRoundedToTwoDecimals(): void
    {
        $ticket = new VipTicket(19.99);

        $this->assertSame(39.98, $ticket->getPrice());
    }

    #[TestDox('La un eveniment gratuit, toate biletele sunt gratuite')]
    public function testFreeEventHasFreeTicketsOfEveryType(): void
    {
        foreach (TicketFactory::all(0) as $ticket) {
            $this->assertSame(0.0, $ticket->getPrice());
        }
    }

    #[TestDox('Un pret de baza negativ este respins')]
    public function testNegativeBasePriceIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new StandardTicket(-10);
    }

    #[TestDox('TicketFactory creeaza clasa potrivita pentru fiecare tip')]
    public function testFactoryCreatesTheRightTicketClass(): void
    {
        $this->assertInstanceOf(StandardTicket::class, TicketFactory::create('standard', 50));
        $this->assertInstanceOf(VipTicket::class, TicketFactory::create('vip', 50));
        $this->assertInstanceOf(StudentTicket::class, TicketFactory::create('student', 50));
    }

    #[TestDox('TicketFactory respinge un tip de bilet necunoscut')]
    public function testFactoryRejectsUnknownTicketType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        TicketFactory::create('gold', 50);
    }

    #[TestDox('Toate cele 3 tipuri de bilet implementeaza TicketInterface')]
    public function testEveryTicketTypeImplementsTheInterface(): void
    {
        $tickets = TicketFactory::all(80);

        $this->assertCount(3, $tickets);
        $this->assertContainsOnlyInstancesOf(TicketInterface::class, $tickets);
    }
}