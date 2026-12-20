<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class Event
{
    public static function recent(int $limit = 6): array
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            "SELECT * FROM events
             WHERE status = 'active'
             AND TIMESTAMP(event_date, event_time) >= NOW()
             ORDER BY event_date ASC, event_time ASC
             LIMIT :limit"
        );

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function search(string $query = '', string $date = ''): array
    {
        $pdo = getConnection();

        $sql = "SELECT * FROM events
                WHERE status = 'active'
                AND TIMESTAMP(event_date, event_time) >= NOW()";

        $params = [];

        if ($query !== '') {
            $sql .= ' AND title LIKE :query';
            $params['query'] = '%' . $query . '%';
        }

        if ($date !== '') {
            $sql .= ' AND event_date = :date';
            $params['date'] = $date;
        }

        $sql .= ' ORDER BY event_date ASC, event_time ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            'SELECT * FROM events WHERE id = :id LIMIT 1'
        );

        $stmt->execute(['id' => $id]);

        $event = $stmt->fetch();

        return $event ?: null;
    }

    public static function findActiveById(int $id): ?array
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            "SELECT * FROM events
             WHERE id = :id
             AND status = 'active'
             AND TIMESTAMP(event_date, event_time) >= NOW()
             LIMIT 1"
        );

        $stmt->execute(['id' => $id]);

        $event = $stmt->fetch();

        return $event ?: null;
    }

    public static function all(): array
    {
        $pdo = getConnection();

        $stmt = $pdo->query(
            'SELECT * FROM events ORDER BY event_date DESC, event_time DESC'
        );

        return $stmt->fetchAll();
    }

    public static function create(array $data, int $createdBy): int
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            'INSERT INTO events (
                title,
                description,
                event_date,
                event_time,
                location,
                ticket_price,
                capacity,
                image,
                created_by
            ) VALUES (
                :title,
                :description,
                :event_date,
                :event_time,
                :location,
                :ticket_price,
                :capacity,
                :image,
                :created_by
            )'
        );

        $stmt->execute([
            'title'        => $data['title'],
            'description'  => $data['description'],
            'event_date'   => $data['event_date'],
            'event_time'   => $data['event_time'],
            'location'     => $data['location'],
            'ticket_price' => $data['ticket_price'],
            'capacity'     => $data['capacity'],
            'image'        => $data['image'] ?? null,
            'created_by'   => $createdBy,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            'UPDATE events SET
                title = :title,
                description = :description,
                event_date = :event_date,
                event_time = :event_time,
                location = :location,
                ticket_price = :ticket_price,
                capacity = :capacity,
                image = :image
             WHERE id = :id'
        );

        return $stmt->execute([
            'title'        => $data['title'],
            'description'  => $data['description'],
            'event_date'   => $data['event_date'],
            'event_time'   => $data['event_time'],
            'location'     => $data['location'],
            'ticket_price' => $data['ticket_price'],
            'capacity'     => $data['capacity'],
            'image'        => $data['image'] ?? null,
            'id'           => $id,
        ]);
    }

    public static function updateStatus(int $id, string $status): bool
    {
        $pdo = getConnection();

        $stmt = $pdo->prepare(
            'UPDATE events SET status = :status WHERE id = :id'
        );

        return $stmt->execute([
            'status' => $status,
            'id'     => $id,
        ]);
    }

    public static function softDelete(int $id): bool
    {
        return self::updateStatus($id, 'deleted');
    }
}