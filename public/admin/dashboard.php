<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Event.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../app/models/Purchase.php';
require_once __DIR__ . '/../../app/models/Message.php';

requireAdmin();

$events    = Event::all();
$users     = User::all();
$purchases = Purchase::all();

$activeEvents = array_filter($events, fn($e) => $e['status'] === 'active');
$totalRevenue = array_sum(array_column($purchases, 'total_amount'));

$pageTitle = 'Painel de Administração';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-speedometer2"></i> Painel de Administração</h1>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 small">Eventos ativos</p>
                            <h2 class="mb-0"><?= count($activeEvents) ?></h2>
                        </div>
                        <i class="bi bi-calendar-event fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 small">Utilizadores</p>
                            <h2 class="mb-0"><?= count($users) ?></h2>
                        </div>
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card text-bg-warning shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 small">Compras</p>
                            <h2 class="mb-0"><?= count($purchases) ?></h2>
                        </div>
                        <i class="bi bi-receipt fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card text-bg-dark shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-0 small">Receita total</p>
                            <h2 class="mb-0"><?= number_format((float) $totalRevenue, 2, ',', '.') ?> €</h2>
                        </div>
                        <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-<?= isSuperAdmin() ? '4' : '6' ?>">
            <a href="<?= BASE_URL ?>/admin/events.php" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-calendar-event"></i> Gerir Eventos
            </a>
        </div>
        <?php if (isSuperAdmin()): ?>
            <div class="col-md-4">
                <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-people"></i> Gerir Utilizadores
                </a>
            </div>
        <?php endif; ?>
        <div class="col-md-<?= isSuperAdmin() ? '4' : '6' ?>">
            <a href="<?= BASE_URL ?>/admin/purchases.php" class="btn btn-outline-warning w-100 py-3">
                <i class="bi bi-receipt"></i> Gerir Compras
            </a>
        </div>
        <div class="col-md-<?= isSuperAdmin() ? '4' : '6' ?>">
            <a href="<?= BASE_URL ?>/admin/messages.php" class="btn btn-outline-info w-100 py-3">
                <i class="bi bi-envelope"></i> Mensagens
                <?php $unread = Message::unreadCount(); ?>
                <?php if ($unread > 0): ?>
                    <span class="badge bg-danger"><?= $unread ?></span>
                <?php endif; ?>
            </a>
        </div>
    </div>

    <h2 class="h5 mt-5 mb-3">Últimas compras</h2>
    <?php $latest = array_slice($purchases, 0, 5); ?>
    <?php if (empty($latest)): ?>
        <p class="text-muted">Ainda não há compras registadas.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Data</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($latest as $p): ?>
                        <tr>
                            <td>#<?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['customer_name']) ?></td>
                            <td><?= number_format((float) $p['total_amount'], 2, ',', '.') ?> €</td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($p['status'])) ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($p['purchased_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>