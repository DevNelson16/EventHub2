<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class Purchase
{
    
    public static function checkout(int $userId, array $cartItems): int
    {
        $pdo = getConnection();

        $total = 0.0;
        foreach ($cartItems as $item) {
            $total += (float) $item['ticket_price'] * (int) $item['quantity'];
        }

        $verificationCode = self::generateVerificationCode();

        $pdo->beginTransaction();
        try {
            
            $eventStmt = $pdo->prepare(
                "SELECT e.id, e.title, e.event_date, e.event_time, e.location, e.ticket_price, e.capacity, e.status,
                        COALESCE((
                            SELECT SUM(pi.quantity)
                            FROM purchase_items pi
                            INNER JOIN purchases p2 ON p2.id = pi.purchase_id
                            WHERE pi.event_id = e.id AND p2.status IN ('pending', 'completed')
                        ), 0) AS sold_quantity
                 FROM events e
                 WHERE e.id = :id
                 FOR UPDATE"
            );

            foreach ($cartItems as $item) {
                $eventStmt->execute(['id' => $item['event_id']]);
                $event = $eventStmt->fetch();

                if (!$event || $event['status'] !== 'active') {
                    throw new RuntimeException('Um dos eventos do carrinho já não está disponível.');
                }

                $remaining = (int) $event['capacity'] - (int) $event['sold_quantity'];
                if ((int) $item['quantity'] > $remaining) {
                    throw new RuntimeException('A quantidade de bilhetes solicitada ultrapassa a capacidade disponível para o evento: ' . $event['title']);
                }
            }

            $stmt = $pdo->prepare(
                'INSERT INTO purchases (user_id, total_amount, status, verification_code)
                 VALUES (:user_id, :total, "completed", :code)'
            );
            $stmt->execute(['user_id' => $userId, 'total' => $total, 'code' => $verificationCode]);
            $purchaseId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO purchase_items
                    (purchase_id, event_id, event_title_snapshot, event_date_snapshot,
                     event_time_snapshot, event_location_snapshot, event_price_snapshot,
                     quantity, subtotal)
                 VALUES
                    (:purchase_id, :event_id, :title, :event_date, :event_time, :location,
                     :price, :quantity, :subtotal)'
            );

            $eventStmt = $pdo->prepare('SELECT location FROM events WHERE id = :id');

            foreach ($cartItems as $item) {
                $subtotal = (float) $item['ticket_price'] * (int) $item['quantity'];

                $eventStmt->execute(['id' => $item['event_id']]);
                $location = (string) ($eventStmt->fetchColumn() ?: 'Local não disponível');

                $itemStmt->execute([
                    'purchase_id' => $purchaseId,
                    'event_id'    => $item['event_id'],
                    'title'       => $item['title'],
                    'event_date'  => $item['event_date'],
                    'event_time'  => $item['event_time'],
                    'location'    => $location,
                    'price'       => $item['ticket_price'],
                    'quantity'    => $item['quantity'],
                    'subtotal'    => $subtotal,
                ]);
            }

            $pdo->commit();
            return $purchaseId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            error_log('Erro no checkout: ' . $e->getMessage());
            throw $e;
        }
    }

   
    private static function generateVerificationCode(): string
    {
        return 'EH-' . strtoupper(bin2hex(random_bytes(8)));
    }

    
    public static function historyForUser(int $userId): array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM purchases WHERE user_id = :user_id ORDER BY purchased_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    
    public static function findById(int $id): ?array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'SELECT p.*, u.name AS customer_name, u.email AS customer_email
             FROM purchases p
             INNER JOIN users u ON u.id = p.user_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $purchase = $stmt->fetch();
        return $purchase ?: null;
    }

    
    public static function itemsForPurchase(int $purchaseId): array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT * FROM purchase_items WHERE purchase_id = :purchase_id');
        $stmt->execute(['purchase_id' => $purchaseId]);
        return $stmt->fetchAll();
    }

    
    public static function belongsToUser(int $purchaseId, int $userId): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT id FROM purchases WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $purchaseId, 'user_id' => $userId]);
        return (bool) $stmt->fetch();
    }

    
    public static function all(): array
    {
        $pdo = getConnection();
        $stmt = $pdo->query(
            'SELECT p.*, u.name AS customer_name, u.email AS customer_email
             FROM purchases p
             INNER JOIN users u ON u.id = p.user_id
             ORDER BY p.purchased_at DESC'
        );
        return $stmt->fetchAll();
    }

    
    public static function updateStatus(int $id, string $status): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('UPDATE purchases SET status = :status WHERE id = :id');
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
