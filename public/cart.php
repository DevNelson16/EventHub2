<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Cart.php';

requireLogin();

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart_id'])) {
    $cartId   = (int) $_POST['update_cart_id'];
    $quantity = max(1, (int) $_POST['quantity']);
    Cart::updateQuantity($cartId, $userId, $quantity);
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$items = Cart::itemsForUser($userId);
$total = 0.0;
foreach ($items as $item) {
    $total += (float) $item['ticket_price'] * (int) $item['quantity'];
}

$pageTitle = 'Carrinho de Compras';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-cart3"></i> Carrinho de Compras</h1>

    <?php if (empty($items)): ?>
        <div class="alert alert-info">
            O teu carrinho está vazio. <a href="<?= BASE_URL ?>/events.php">Explora os eventos disponíveis</a>.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th>Data</th>
                        <th>Preço unitário</th>
                        <th style="width: 140px;">Quantidade</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $subtotal = (float) $item['ticket_price'] * (int) $item['quantity']; ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($item['title']) ?>
                                <?php if ($item['event_status'] !== 'active'): ?>
                                    <span class="badge bg-warning text-dark">Evento indisponível</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($item['event_date'])) ?></td>
                            <td><?= number_format((float) $item['ticket_price'], 2, ',', '.') ?> €</td>
                            <td>
                                <form method="POST" action="<?= BASE_URL ?>/cart.php" class="d-flex gap-1">
                                    <input type="hidden" name="update_cart_id" value="<?= $item['cart_id'] ?>">
                                    <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>"
                                           min="1" class="form-control form-control-sm" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Atualizar">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="fw-bold"><?= number_format($subtotal, 2, ',', '.') ?> €</td>
                            <td>
                                <a href="<?= BASE_URL ?>/cart-remove.php?id=<?= $item['cart_id'] ?>"
                                   class="btn btn-sm btn-outline-danger btn-confirm-delete" title="Remover">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total</th>
                        <th colspan="2"><?= number_format($total, 2, ',', '.') ?> €</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="text-end">
            <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-success btn-lg">
                <i class="bi bi-check-circle"></i> Finalizar Compra
            </a>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>