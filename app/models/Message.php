<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class Message
{
    public static function create(int $userId, string $name, string $email, string $subject, string $message): int
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (user_id, name, email, subject, message)
             VALUES (:user_id, :name, :email, :subject, :message)'
        );
        $stmt->execute([
            'user_id' => $userId,
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message,
        ]);

        return (int) $pdo->lastInsertId();
    }


    public static function all(): array
    {
        $pdo = getConnection();
        $stmt = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }


    public static function unreadCount(): int
    {
        $pdo = getConnection();
        $stmt = $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0');
        return (int) $stmt->fetchColumn();
    }


    public static function markAsRead(int $id): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }


    public static function delete(int $id): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
