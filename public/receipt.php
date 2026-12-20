<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Purchase.php';
require_once __DIR__ . '/../app/models/Mailer.php';
require_once __DIR__ . '/../app/includes/receipt-template.php';

requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$purchase = $id > 0 ? Purchase::findById($id) : null;

if ($purchase === null) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}


if (!isAdmin() && !Purchase::belongsToUser($id, (int) $_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$items = Purchase::itemsForPurchase($id);

$emailSent = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_email']) && isAdmin()) {
    $html = renderReceiptHtml($purchase, $items, true);
    $body = Mailer::wrapLayout('O teu comprovativo EventHub', $html);
    $emailSent = Mailer::send(
        $purchase['customer_email'],
        'EventHub — Comprovativo da compra #' . $purchase['id'],
        $body
    );
}

$backUrl = isAdmin() ? BASE_URL . '/admin/purchases.php' : BASE_URL . '/purchase-history.php';

$pageTitle = 'Comprovativo #' . $purchase['id'];
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<style>
    @media print {
        .no-print { display: none !important; }
        nav, footer { display: none !important; }
    }
</style>
<main class="container my-5" style="max-width: 640px;">
    <div class="no-print d-flex justify-content-between align-items-center mb-4">
        <a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        <div class="d-flex gap-2">
            <?php if (isAdmin()): ?>
                <form method="POST" action="<?= BASE_URL ?>/receipt.php?id=<?= $purchase['id'] ?>">
                    <button type="submit" name="send_email" value="1" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-envelope"></i> Enviar por email
                    </button>
                </form>
            <?php endif; ?>
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="bi bi-download"></i> Descarregar (PDF)
            </button>
        </div>
    </div>

    <?php if ($emailSent === true): ?>
        <div class="alert alert-success no-print">Comprovativo enviado para <?= htmlspecialchars($purchase['customer_email']) ?>.</div>
    <?php elseif ($emailSent === false): ?>
        <div class="alert alert-danger no-print">
            Não foi possível enviar o email. Verifica a configuração de SMTP do XAMPP.
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <?= renderReceiptHtml($purchase, $items, false) ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>