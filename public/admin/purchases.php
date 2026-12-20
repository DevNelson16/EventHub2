<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Purchase.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_id'], $_POST['status'])) {
    $purchaseId = (int) $_POST['purchase_id'];
    $newStatus  = $_POST['status'];

    if (in_array($newStatus, ['pending', 'completed', 'cancelled'], true)) {
        Purchase::updateStatus($purchaseId, $newStatus);
    }
    header('Location: ' . BASE_URL . '/admin/purchases.php');
    exit;
}

$purchases = Purchase::all();

$pageTitle = 'Gerir Compras';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-receipt"></i> Gerir Compras</h1>

    <?php if (empty($purchases)): ?>
        <div class="alert alert-info">Ainda não há compras registadas.</div>
    <?php else: ?>
        <div class="accordion" id="purchasesAccordion">
            <?php foreach ($purchases as $index => $purchase): ?>
                <?php $items = Purchase::itemsForPurchase((int) $purchase['id']); ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#p<?= $purchase['id'] ?>">
                            <div class="d-flex justify-content-between w-100 me-3 flex-wrap gap-2">
                                <span>
                                    Compra #<?= $purchase['id'] ?> —
                                    <?= htmlspecialchars($purchase['customer_name']) ?>
                                    (<?= htmlspecialchars($purchase['customer_email']) ?>)
                                </span>
                                <span>
                                    <?= date('d/m/Y H:i', strtotime($purchase['purchased_at'])) ?> —
                                    <strong><?= number_format((float) $purchase['total_amount'], 2, ',', '.') ?> €</strong>
                                    <span class="badge bg-<?= $purchase['status'] === 'completed' ? 'success' : ($purchase['status'] === 'cancelled' ? 'danger' : 'warning') ?> ms-2">
                                        <?= htmlspecialchars(ucfirst($purchase['status'])) ?>
                                    </span>
                                </span>
                            </div>
                        </button>
                    </h2>
                    <div id="p<?= $purchase['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#purchasesAccordion">
                        <div class="accordion-body">
                            <a href="<?= BASE_URL ?>/receipt.php?id=<?= $purchase['id'] ?>" class="btn btn-sm btn-outline-primary mb-3">
                                <i class="bi bi-receipt-cutoff"></i> Ver / Baixar / Enviar comprovativo
                            </a>
                            <table class="table table-sm mb-3">
                                <thead>
                                    <tr><th>Evento</th><th>Preço unitário</th><th>Quantidade</th><th>Subtotal</th></tr>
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

                            <form method="POST" action="<?= BASE_URL ?>/admin/purchases.php" class="d-flex align-items-center gap-2">
                                <input type="hidden" name="purchase_id" value="<?= $purchase['id'] ?>">
                                <label class="mb-0">Alterar estado:</label>
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="pending" <?= $purchase['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                                    <option value="completed" <?= $purchase['status'] === 'completed' ? 'selected' : '' ?>>Concluída</option>
                                    <option value="cancelled" <?= $purchase['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelada</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-save"></i> Guardar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>