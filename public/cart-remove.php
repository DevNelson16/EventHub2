<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Cart.php';

requireLogin();

$cartId = (int) ($_GET['id'] ?? 0);

if ($cartId > 0) {
    Cart::remove($cartId, (int) $_SESSION['user_id']);
}

header('Location: ' . BASE_URL . '/cart.php');
exit;