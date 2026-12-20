<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Cart.php';
require_once __DIR__ . '/../app/models/Purchase.php';
require_once __DIR__ . '/../app/models/Mailer.php';
require_once __DIR__ . '/../app/includes/receipt-template.php';

requireLogin();

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$items = Cart::itemsForUser($userId);

if (empty($items)) {
    header('Location: ' . BASE_URL . '/cart.php');
    exit;
}

$total = 0.0;
foreach ($items as $item) {
    $total += (float) $item['ticket_price'] * (int) $item['quantity'];
}

$purchaseId = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_checkout'])) {
    try {
        $purchaseId = Purchase::checkout($userId, $items);
        Cart::clear($userId);
    } catch (Throwable $e) {
        $errors[] = $e instanceof RuntimeException
            ? $e->getMessage()
            : 'Não foi possível concluir a compra. Atualiza o carrinho e tenta novamente.';
    }

    if ($purchaseId !== null) {
        $purchase = Purchase::findById($purchaseId);
        $purchaseItems = Purchase::itemsForPurchase($purchaseId);
        if ($purchase !== null) {
            $html = renderReceiptHtml($purchase, $purchaseItems, true);
            $body = Mailer::wrapLayout('O teu bilhete EventHub', $html);
            Mailer::send($purchase['customer_email'], 'EventHub — O teu bilhete #' . $purchaseId, $body);
        }
    }
}

$pageTitle = 'Finalizar Compra';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if ($purchaseId !== null): ?>
        <div class="text-center py-5">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            <h1 class="h3 mt-3">Compra confirmada!</h1>
            <p class="text-muted">O teu número de compra é <strong>#<?= $purchaseId ?></strong>.</p>
            <p class="text-muted small">O bilhete foi enviado para o teu email. Também podes descarregá-lo abaixo.</p>
            <a href="<?= BASE_URL ?>/receipt.php?id=<?= $purchaseId ?>" class="btn btn-outline-primary mt-2">
                <i class="bi bi-receipt-cutoff"></i> Ver / Baixar comprovativo
            </a>
            <a href="<?= BASE_URL ?>/purchase-history.php" class="btn btn-primary mt-2">
                Ver histórico de compras
            </a>
            <a href="<?= BASE_URL ?>/events.php" class="btn btn-outline-secondary mt-2">
                Continuar a explorar eventos
            </a>
        </div>
    <?php else: ?>
        <h1 class="h3 mb-4">Resumo da Compra</h1>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Evento</th>
                        <th>Data</th>
                        <th>Preço unitário</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $subtotal = (float) $item['ticket_price'] * (int) $item['quantity']; ?>
                        <tr>
                            <td><?= htmlspecialchars($item['title']) ?></td>
                            <td><?= date('d/m/Y', strtotime($item['event_date'])) ?></td>
                            <td><?= number_format((float) $item['ticket_price'], 2, ',', '.') ?> €</td>
                            <td><?= (int) $item['quantity'] ?></td>
                            <td><?= number_format($subtotal, 2, ',', '.') ?> €</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total a pagar</th>
                        <th><?= number_format($total, 2, ',', '.') ?> €</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/checkout.php" class="text-end">
            <a href="<?= BASE_URL ?>/cart.php" class="btn btn-outline-secondary">Voltar ao carrinho</a>
            <button type="submit" name="confirm_checkout" value="1" class="btn btn-success btn-lg">
                <i class="bi bi-credit-card"></i> Confirmar Compra
            </button>
        </form>
        <p class="text-muted small mt-2">
            Nota: este é um projeto académico — não é processado nenhum pagamento real.
        </p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>