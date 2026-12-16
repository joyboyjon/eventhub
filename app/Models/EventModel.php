<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class EventModel extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    /**
     * Partea comuna a interogarilor: evenimentul + categoria + organizatorul + biletele vandute.
     */
    private const BASE_SELECT = "
        SELECT e.*,
               c.name AS category_name,
               c.color AS category_color,
               u.name AS organizer_name,
               (SELECT COUNT(*) FROM tickets t
                WHERE t.event_id = e.id AND t.status = 'active') AS tickets_sold
        FROM events e
        JOIN categories c ON c.id = e.category_id
        JOIN users u ON u.id = e.organizer_id
    ";

    /**
     * Evenimentele aprobate care nu au avut loc inca, cele mai apropiate primele.
     */
    public function findUpcoming(?int $limit = null): array
    {
        $sql = self::BASE_SELECT . "
            WHERE e.status = 'approved' AND e.event_date > NOW()
            ORDER BY e.event_date";

        if ($limit !== null) {
            $sql .= ' LIMIT :limit';
        }

        $stmt = $this->db->prepare($sql);
        if ($limit !== null) {
            $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . ' WHERE e.id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findByOrganizer(int $organizerId): array
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . '
            WHERE e.organizer_id = :organizer_id
            ORDER BY e.event_date DESC');
        $stmt->execute(['organizer_id' => $organizerId]);

        return $stmt->fetchAll();
    }

    public function findPending(): array
    {
        $stmt = $this->db->prepare(self::BASE_SELECT . "
            WHERE e.status = 'pending'
            ORDER BY e.created_at");
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Un eveniment nou intra mereu ca "pending" si asteapta aprobarea adminului.
     */
    public function create(array $data, int $organizerId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events
                (organizer_id, category_id, title, description, location, city,
                 event_date, capacity, base_price, image, status)
             VALUES
                (:organizer_id, :category_id, :title, :description, :location, :city,
                 :event_date, :capacity, :base_price, :image, :status)'
        );
        $stmt->execute($this->toParams($data) + [
            'organizer_id' => $organizerId,
            'status' => self::STATUS_PENDING,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Dupa editare, evenimentul trebuie reaprobat de admin.
     */
    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE events SET
                category_id = :category_id, title = :title, description = :description,
                location = :location, city = :city, event_date = :event_date,
                capacity = :capacity, base_price = :base_price, image = :image,
                status = :status, rejection_reason = NULL
             WHERE id = :id'
        );
        $stmt->execute($this->toParams($data) + [
            'id' => $id,
            'status' => self::STATUS_PENDING,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM events WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function approve(int $id): void
    {
        $stmt = $this->db->prepare(
            "UPDATE events SET status = 'approved', rejection_reason = NULL WHERE id = :id"
        );
        $stmt->execute(['id' => $id]);
    }

    public function reject(int $id, string $reason): void
    {
        $stmt = $this->db->prepare(
            "UPDATE events SET status = 'rejected', rejection_reason = :reason WHERE id = :id"
        );
        $stmt->execute(['id' => $id, 'reason' => $reason]);
    }

    /**
     * Pastreaza doar campurile care se salveaza in tabel.
     */
    private function toParams(array $data): array
    {
        return [
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'location' => $data['location'],
            'city' => $data['city'],
            'event_date' => date('Y-m-d H:i:s', strtotime($data['event_date'])),
            'capacity' => $data['capacity'],
            'base_price' => $data['base_price'],
            'image' => $data['image'],
        ];
    }
}