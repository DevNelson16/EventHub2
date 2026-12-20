<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class Cart
{
    public static function add(int $userId, int $eventId, int $quantity): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO cart (user_id, event_id, quantity)
             VALUES (:user_id, :event_id, :quantity)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)'
        );
        return $stmt->execute([
            'user_id'  => $userId,
            'event_id' => $eventId,
            'quantity' => $quantity,
        ]);
    }

    public static function soldQuantity(int $eventId): int
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(pi.quantity), 0)
             FROM purchase_items pi
             INNER JOIN purchases p ON p.id = pi.purchase_id
             WHERE pi.event_id = :event_id
               AND p.status IN ('pending', 'completed')"
        );
        $stmt->execute(['event_id' => $eventId]);
        return (int) $stmt->fetchColumn();
    }

    public static function quantityForUserEvent(int $userId, int $eventId): int
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'SELECT COALESCE(quantity, 0) FROM cart WHERE user_id = :user_id AND event_id = :event_id LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId, 'event_id' => $eventId]);
        return (int) $stmt->fetchColumn();
    }


    public static function availableForEvent(int $eventId, int $capacity, int $userId = 0): int
    {
        $inCart = $userId > 0 ? self::quantityForUserEvent($userId, $eventId) : 0;
        return max(0, $capacity - self::soldQuantity($eventId) - $inCart);
    }

    public static function itemsForUser(int $userId): array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'SELECT c.id AS cart_id, c.quantity, c.event_id,
                    e.title, e.event_date, e.event_time, e.ticket_price, e.image, e.status AS event_status
             FROM cart c
             INNER JOIN events e ON e.id = c.event_id
             WHERE c.user_id = :user_id
             ORDER BY c.added_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }


    public static function updateQuantity(int $cartId, int $userId, int $quantity): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'SELECT c.event_id, e.capacity
             FROM cart c
             INNER JOIN events e ON e.id = c.event_id
             WHERE c.id = :id AND c.user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['id' => $cartId, 'user_id' => $userId]);
        $item = $stmt->fetch();

        if (!$item) {
            return false;
        }

        $sold = self::soldQuantity((int) $item['event_id']);
        $max = max(1, (int) $item['capacity'] - $sold);
        $quantity = min($quantity, $max);

        $stmt = $pdo->prepare(
            'UPDATE cart SET quantity = :quantity WHERE id = :id AND user_id = :user_id'
        );
        return $stmt->execute(['quantity' => $quantity, 'id' => $cartId, 'user_id' => $userId]);
    }

    public static function remove(int $cartId, int $userId): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('DELETE FROM cart WHERE id = :id AND user_id = :user_id');
        return $stmt->execute(['id' => $cartId, 'user_id' => $userId]);
    }


    public static function clear(int $userId): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = :user_id');
        return $stmt->execute(['user_id' => $userId]);
    }


    public static function countItems(int $userId): int
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity), 0) AS total FROM cart WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }
}
