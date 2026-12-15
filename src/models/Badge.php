<?php

class Badge
{
    public static function create(int $registrationId, string $badgeCode): int
    {
        $stmt = db()->prepare(
            'INSERT INTO badges (registration_id, badge_code)
             VALUES (:registration_id, :badge_code)
             RETURNING id'
        );
        $stmt->execute([
            'registration_id' => $registrationId,
            'badge_code' => $badgeCode,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function findByCode(string $code): ?array
    {
        $stmt = db()->prepare(
            'SELECT b.*, r.user_id, r.event_id, r.status,
                    u.name AS user_name, u.email AS user_email,
                    e.title AS event_title, e.event_date, e.location
             FROM badges b
             JOIN registrations r ON r.id = b.registration_id
             JOIN users u ON u.id = r.user_id
             JOIN events e ON e.id = r.event_id
             WHERE b.badge_code = :code LIMIT 1'
        );
        $stmt->execute(['code' => $code]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function existsForRegistration(int $registrationId): bool
    {
        $stmt = db()->prepare(
            'SELECT 1 FROM badges
             WHERE registration_id = :registration_id LIMIT 1'
        );
        $stmt->execute(['registration_id' => $registrationId]);
        return (bool) $stmt->fetchColumn();
    }
}