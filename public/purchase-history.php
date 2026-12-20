<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Purchase.php';

requireLogin();

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$purchases = Purchase::historyForUser($userId);

$pageTitle = 'Histórico de Compras';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-receipt"></i> Histórico de Compras</h1>

    <?php if (empty($purchases)): ?>
        <div class="alert alert-info">
            Ainda não fizeste nenhuma compra. <a href="<?= BASE_URL ?>/events.php">Explora os eventos disponíveis</a>.
        </div>
    <?php else: ?>
        <div class="accordion" id="purchaseAccordion">
            <?php foreach ($purchases as $index => $purchase): ?>
                <?php $items = Purchase::itemsForPurchase((int) $purchase['id']); ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" type="button"
                                data-bs-toggle="collapse" data-bs-target="#purchase<?= $purchase['id'] ?>">
                            <div class="d-flex justify-content-between w-100 me-3">
                                <span>
                                    Compra #<?= $purchase['id'] ?> —
                                    <?= date('d/m/Y H:i', strtotime($purchase['purchased_at'])) ?>
                                </span>
                                <span class="badge bg-<?= $purchase['status'] === 'completed' ? 'success' : ($purchase['status'] === 'cancelled' ? 'danger' : 'warning') ?>">
                                    <?= htmlspecialchars(ucfirst($purchase['status'])) ?>
                                </span>
                            </div>
                        </button>
                    </h2>
                    <div class="px-3 pt-3">
                        <a href="<?= BASE_URL ?>/receipt.php?id=<?= $purchase['id'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-receipt-cutoff"></i> Ver / Baixar comprovativo
                        </a>
                    </div>
                    <div id="purchase<?= $purchase['id'] ?>"
                         class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                         data-bs-parent="#purchaseAccordion">
                        <div class="accordion-body">
                            <table class="table table-sm mb-2">
                                <thead>
                                    <tr>
                                        <th>Evento</th>
                                        <th>Preço unitário</th>
                                        <th>Quantidade</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($item['event_title_snapshot']) ?></td>
                                            <td><?= number_format((float) $item['event_price_snapshot'], 2, ',', '.') ?> €</td>
                                            <td><?= (int) $item['quantity'] ?></td>
                                            <td><?= number_format((float) $item['subtotal'], 2, ',', '.') ?> €</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <p class="text-end fw-bold mb-0">
                                Total: <?= number_format((float) $purchase['total_amount'], 2, ',', '.') ?> €
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>