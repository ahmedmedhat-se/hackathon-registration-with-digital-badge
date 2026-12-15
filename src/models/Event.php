<?php

class Event
{
    public static function all(): array
    {
        $stmt = db()->prepare(
            'SELECT * FROM events ORDER BY event_date ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare(
            'SELECT * FROM events WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO events (title, description, event_date, location, max_participants)
             VALUES (:title, :description, :event_date, :location, :max_participants)
             RETURNING id'
        );
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'max_participants' => $data['max_participants'] ?? null,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = db()->prepare(
            'UPDATE events
             SET title = :title,
                 description = :description,
                 event_date = :event_date,
                 location = :location,
                 max_participants = :max_participants
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'],
            'event_date' => $data['event_date'],
            'location' => $data['location'],
            'max_participants' => $data['max_participants'] ?? null,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function delete(int $id): bool
    {
        $stmt = db()->prepare('DELETE FROM events WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}