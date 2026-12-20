<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (isset($_SESSION['user_id']) && (!isset($_SESSION['user_name']) || !isset($_SESSION['user_role']))) {
    require_once __DIR__ . '/../models/User.php';
    $currentUser = User::findById((int) $_SESSION['user_id']);

    if ($currentUser === null) {
        $_SESSION = [];
        session_destroy();
    } else {
        $_SESSION['user_name'] = $currentUser['name'];
        $_SESSION['user_role'] = $currentUser['role'];
    }
}


function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}


function isAdmin(): bool
{
    return isLoggedIn() && in_array($_SESSION['user_role'] ?? '', ['admin', 'super_admin'], true);
}

function isSuperAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'super_admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function requireSuperAdmin(): void
{
    requireAdmin();
    if (!isSuperAdmin()) {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
}

function logoutUser(): void
{
    $_SESSION = [];
    session_destroy();
}
