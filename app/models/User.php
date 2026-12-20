<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

class User
{
    
    public static function findByEmail(string $email): ?array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    
    public static function findById(int $id): ?array
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    
    public static function create(string $name, string $email, string $password, ?string $phone = null): int
    {
        $pdo = getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, phone, role)
             VALUES (:name, :email, :password_hash, :phone, "client")'
        );
        $stmt->execute([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => $hash,
            'phone'         => $phone,
        ]);

        return (int) $pdo->lastInsertId();
    }

    
    public static function createAdmin(string $name, string $email, string $password): int
    {
        $pdo = getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, "admin")'
        );
        $stmt->execute([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => $hash,
        ]);

        return (int) $pdo->lastInsertId();
    }

    
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    
    public static function updateProfile(int $id, string $name, ?string $phone): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('UPDATE users SET name = :name, phone = :phone WHERE id = :id');
        return $stmt->execute(['name' => $name, 'phone' => $phone, 'id' => $id]);
    }

  
    public static function updateOwnEmail(int $id, string $email): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('UPDATE users SET email = :email WHERE id = :id');
        return $stmt->execute(['email' => $email, 'id' => $id]);
    }

    
    public static function updatePassword(int $id, string $newPassword): bool
    {
        $pdo = getConnection();
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        return $stmt->execute(['hash' => $hash, 'id' => $id]);
    }

    
    public static function all(): array
    {
        $pdo = getConnection();
        $stmt = $pdo->query('SELECT id, name, email, phone, role, status, created_at FROM users ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    
    public static function updateByAdmin(int $id, string $name, string $email, string $role, string $status): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare(
            'UPDATE users SET name = :name, email = :email, role = :role, status = :status WHERE id = :id'
        );
        return $stmt->execute([
            'name' => $name, 'email' => $email, 'role' => $role, 'status' => $status, 'id' => $id,
        ]);
    }

    
    public static function delete(int $id): bool
    {
        $pdo = getConnection();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}