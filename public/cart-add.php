<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Event.php';
require_once __DIR__ . '/../app/models/Cart.php';

requireLogin();

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/events.php');
    exit;
}

$eventId  = (int) ($_POST['event_id'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 1);

$event = Event::findActiveById($eventId);

if ($event === null || $quantity < 1) {
    header('Location: ' . BASE_URL . '/events.php');
    exit;
}


$userId = (int) $_SESSION['user_id'];
$available = Cart::availableForEvent($eventId, (int) $event['capacity'], $userId);

if ($available < 1) {
    header('Location: ' . BASE_URL . '/event-details.php?id=' . $eventId . '&error=capacity');
    exit;
}

$quantity = min($quantity, $available);
Cart::add($userId, $eventId, $quantity);

header('Location: ' . BASE_URL . '/event-details.php?id=' . $eventId . '&added=1');
exit;