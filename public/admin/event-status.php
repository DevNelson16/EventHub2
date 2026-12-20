<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Event.php';

requireAdmin();

$id     = (int) ($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';

$allowed = ['active', 'cancelled', 'deleted'];

if ($id > 0 && in_array($status, $allowed, true)) {
    Event::updateStatus($id, $status);
}

header('Location: ' . BASE_URL . '/admin/events.php');
exit;