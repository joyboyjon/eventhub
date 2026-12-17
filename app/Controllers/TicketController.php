<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\TicketException;
use App\Models\EventModel;
use App\Models\TicketModel;
use App\Models\UserModel;
use App\Services\TicketService;
use App\Tickets\TicketFactory;
use InvalidArgumentException;

class TicketController extends Controller
{
    private TicketModel $tickets;
    private EventModel $events;
    private TicketService $ticketService;

    public function __construct()
    {
        parent::__construct();
        $this->tickets = new TicketModel();
        $this->events = new EventModel();
        $this->ticketService = new TicketService();
    }

    /**
     * Cumpararea unui bilet. Doar participantii pot cumpara, doar prin POST.
     */
    public function buy(): void
    {
        $this->requirePost();
        $user = $this->requireRole(UserModel::ROLE_PARTICIPANT);

        $event = $this->events->findById($this->queryInt('event_id'));
        if ($event === null || $event['status'] !== EventModel::STATUS_APPROVED) {
            throw new NotFoundException('Evenimentul căutat nu există.');
        }

        try {
            $ticket = TicketFactory::create($this->input('type'), (float) $event['base_price']);
        } catch (InvalidArgumentException) {
            Session::flash('error', 'Alege un tip de bilet.');
            $this->redirect('events', 'show', ['id' => $event['id']]);
        }

        try {
            $owned = $this->tickets->countActiveForUser($event['id'], $user['id']);
            $this->ticketService->assertCanPurchase($event, $owned);

            $ticketId = $this->tickets->create($event['id'], $user['id'], $ticket, $this->generateUniqueCode());
        } catch (TicketException $e) {
            // SoldOutException, EventExpiredException sau TicketLimitException
            Session::flash('error', $e->getMessage());
            $this->redirect('events', 'show', ['id' => $event['id']]);
        }

        Session::flash('success', 'Ai cumpărat un bilet ' . $ticket->getLabel() . '. Ne vedem la eveniment!');
        $this->redirect('tickets', 'show', ['id' => $ticketId]);
    }

    public function mine(): void
    {
        $user = $this->requireRole(UserModel::ROLE_PARTICIPANT);

        $this->render('tickets/mine', [
            'title' => 'Biletele mele',
            'tickets' => $this->tickets->findByUser($user['id']),
        ]);
    }

    public function show(): void
    {
        $ticket = $this->findOwnedTicket($this->queryInt('id'));

        $this->render('tickets/show', [
            'title' => 'Bilet ' . $ticket['code'],
            'ticket' => $ticket,
            'ticketType' => TicketFactory::create($ticket['type'], 0),
        ]);
    }

    public function cancel(): void
    {
        $this->requirePost();
        $ticket = $this->findOwnedTicket($this->queryInt('id'));

        try {
            $this->ticketService->assertCanCancel($ticket);
            $this->tickets->cancel($ticket['id']);
            Session::flash('success', 'Biletul ' . $ticket['code'] . ' a fost anulat.');
        } catch (TicketException $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('tickets', 'mine');
    }

    /**
     * Biletul cerut, doar daca apartine participantului logat.
     */
    private function findOwnedTicket(int $id): array
    {
        $user = $this->requireRole(UserModel::ROLE_PARTICIPANT);
        $ticket = $this->tickets->findById($id);

        if ($ticket === null) {
            throw new NotFoundException('Biletul căutat nu există.');
        }

        if ((int) $ticket['user_id'] !== $user['id']) {
            throw new ForbiddenException('Poți vedea doar biletele tale.');
        }

        return $ticket;
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = $this->ticketService->generateCode();
        } while ($this->tickets->codeExists($code));

        return $code;
    }
}