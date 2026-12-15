<?php

class RegistrationController
{
    public static function create(int $userId, int $eventId): int
    {
        $stmt = db()->prepare(
            'INSERT INTO registrations (user_id, event_id, status)
             VALUES (:user_id, :event_id, :status)
             RETURNING id'
        );
        $stmt->execute([
            'user_id' => $userId,
            'event_id' => $eventId,
            'status' => 'pending',
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare(
            'SELECT r.*, u.name AS user_name, u.email AS user_email,
                    e.title AS event_title, e.event_date, e.location
             FROM registrations r
             JOIN users u ON u.id = r.user_id
             JOIN events e ON e.id = r.event_id
             WHERE r.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function exists(int $userId, int $eventId): bool
    {
        $stmt = db()->prepare(
            'SELECT 1 FROM registrations
             WHERE user_id = :user_id AND event_id = :event_id LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId, 'event_id' => $eventId]);
        return (bool) $stmt->fetchColumn();
    }

    public static function forUser(int $userId): array
    {
        $stmt = db()->prepare(
            'SELECT r.*, e.title AS event_title, e.event_date, e.location,
                    b.badge_code
             FROM registrations r
             JOIN events e ON e.id = r.event_id
             LEFT JOIN badges b ON b.registration_id = r.id
             WHERE r.user_id = :user_id
             ORDER BY r.created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function allWithDetails(): array
    {
        $stmt = db()->prepare(
            'SELECT r.*, u.name AS user_name, u.email AS user_email,
                    e.title AS event_title
             FROM registrations r
             JOIN users u ON u.id = r.user_id
             JOIN events e ON e.id = r.event_id
             ORDER BY r.created_at DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $allowed = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = db()->prepare(
            'UPDATE registrations SET status = :status WHERE id = :id'
        );
        $stmt->execute(['status' => $status, 'id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public static function countApprovedByEvent(int $eventId): int
    {
        $stmt = db()->prepare(
            "SELECT COUNT(*) FROM registrations
             WHERE event_id = :event_id AND status = 'approved'"
        );
        $stmt->execute(['event_id' => $eventId]);
        return (int) $stmt->fetchColumn();
    }
}