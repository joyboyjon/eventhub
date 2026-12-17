<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Tickets\TicketInterface;

class TicketModel extends Model
{
    /**
     * Biletul + datele evenimentului de care apartine.
     */
    private const BASE_SELECT = '
        SELECT t.*,
               e.title AS event_title,
               e.event_date,
               e.location,
               e.city,
               e.image,
               c.color AS category_color,
               u.name AS holder_name
        FROM tickets t
        JOIN events e ON e.id = t.event_id
        JOIN categories c ON c.id = e.category_id
        JOIN users u ON u.id = t.user_id
    ';

    /**
     * Salveaza un bilet. Tipul si pretul vin din obiectul de bilet (Standard, VIP sau Student).
     */
    public function create(int $eventId, int $userId, TicketInterface $ticket, string $code): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tickets (event_id, user_id, type, price_paid, code)
             VALUES (:event_id, :user_id, :type, :price_paid, :code)'
        );
        $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
            'type' => $ticket->getType(),
            'price_paid' => $ticket->getPrice(),
            'code' => $code,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . ' WHERE t.id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Biletele unui utilizator: intai cele active pentru evenimente viitoare.
     */
    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . "
            WHERE t.user_id = :user_id
            ORDER BY t.status = 'active' DESC, e.event_date > NOW() DESC, e.event_date, t.created_at DESC");
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    /**
     * Biletele active ale unui eveniment, pentru lista de participanti a organizatorului.
     */
    public function findActiveByEvent(int $eventId): array
    {
        $stmt = $this->db->prepare(
            "SELECT t.*, u.name AS holder_name, u.email AS holder_email
             FROM tickets t
             JOIN users u ON u.id = t.user_id
             WHERE t.event_id = :event_id AND t.status = 'active'
             ORDER BY t.created_at"
        );
        $stmt->execute(['event_id' => $eventId]);

        return $stmt->fetchAll();
    }

    /**
     * Numarul de bilete si incasarile pe fiecare tip de bilet, pentru un eveniment.
     */
    public function summaryByEvent(int $eventId): array
    {
        $stmt = $this->db->prepare(
            "SELECT type, COUNT(*) AS sold, SUM(price_paid) AS revenue
             FROM tickets
             WHERE event_id = :event_id AND status = 'active'
             GROUP BY type"
        );
        $stmt->execute(['event_id' => $eventId]);

        $summary = [];
        foreach ($stmt->fetchAll() as $row) {
            $summary[$row['type']] = $row;
        }

        return $summary;
    }

    public function countActiveForUser(int $eventId, int $userId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM tickets
             WHERE event_id = :event_id AND user_id = :user_id AND status = 'active'"
        );
        $stmt->execute(['event_id' => $eventId, 'user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    public function codeExists(string $code): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tickets WHERE code = :code');
        $stmt->execute(['code' => $code]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function cancel(int $id): void
    {
        $stmt = $this->db->prepare("UPDATE tickets SET status = 'cancelled' WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}