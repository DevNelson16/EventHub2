<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/User.php';

requireSuperAdmin();

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0 && $id !== (int) $_SESSION['user_id']) {
    $target = User::findById($id);
    // Nunca permitir excluir uma conta de administrador principal por esta via.
    if ($target !== null && $target['role'] !== 'super_admin') {
        User::delete($id);
    }
}

header('Location: ' . BASE_URL . '/admin/users.php');
exit;