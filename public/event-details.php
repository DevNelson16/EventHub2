<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Event.php';
require_once __DIR__ . '/../app/models/Cart.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$event = $id > 0 ? Event::findActiveById($id) : null;

$availableSeats = 0;
if ($event !== null) {
    $reserverForMe = (isLoggedIn() && !isAdmin()) ? (int) $_SESSION['user_id'] : 0;
    $availableSeats = Cart::availableForEvent((int) $event['id'], (int) $event['capacity'], $reserverForMe);
}

if ($event === null) {
    http_response_code(404);
    $pageTitle = 'Evento não encontrado';
    require __DIR__ . '/../app/includes/header.php';
    require __DIR__ . '/../app/includes/navbar.php';
    ?>
    <main class="container my-5 text-center">
        <h1 class="h3">Evento não encontrado</h1>
        <p class="text-muted">O evento que procuras não existe ou já não está disponível.</p>
        <a href="<?= BASE_URL ?>/events.php" class="btn btn-primary">Ver todos os eventos</a>
    </main>
    <?php
    require __DIR__ . '/../app/includes/footer.php';
    exit;
}

$pageTitle = $event['title'];
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Bilhete(s) adicionado(s) ao carrinho com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <img src="<?= $event['image'] ? BASE_URL . '/assets/img/' . htmlspecialchars($event['image']) : 'https://picsum.photos/seed/event' . (int) $event['id'] . '/600/400' ?>"
                 class="img-fluid rounded shadow-sm" alt="<?= htmlspecialchars($event['title']) ?>">
        </div>
        <div class="col-md-6">
            <h1 class="h3"><?= htmlspecialchars($event['title']) ?></h1>

            <p class="mb-1"><i class="bi bi-calendar3"></i>
                <?= date('d/m/Y', strtotime($event['event_date'])) ?>
                às <?= date('H:i', strtotime($event['event_time'])) ?>
            </p>
            <p class="mb-1"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['location']) ?></p>
            <p class="mb-3">
                <i class="bi bi-ticket-perforated"></i>
                <?php if ($availableSeats > 0): ?>
                    <?= $availableSeats ?> lugar<?= $availableSeats === 1 ? '' : 'es' ?> disponíve<?= $availableSeats === 1 ? 'l' : 'is' ?>
                    <span class="text-muted small">(de <?= (int) $event['capacity'] ?> no total)</span>
                <?php else: ?>
                    <span class="badge bg-danger">Esgotado</span>
                <?php endif; ?>
            </p>

            <?php if (isset($_GET['error']) && $_GET['error'] === 'capacity'): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    Já não há lugares suficientes disponíveis para esse evento.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($event['description'] ?? '')) ?></p>

            <h2 class="h4 text-primary mb-3">
                <?= number_format((float) $event['ticket_price'], 2, ',', '.') ?> € <small class="text-muted fs-6">/ bilhete</small>
            </h2>

            <?php if (isLoggedIn() && !isAdmin() && $availableSeats > 0): ?>
                <form method="POST" action="<?= BASE_URL ?>/cart-add.php" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                    <label for="quantity" class="mb-0">Quantidade:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1"
                           max="<?= $availableSeats ?>" class="form-control" style="width: 90px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cart-plus"></i> Adicionar ao carrinho
                    </button>
                </form>
            <?php elseif (isLoggedIn() && !isAdmin()): ?>
                <button type="button" class="btn btn-secondary" disabled>
                    <i class="bi bi-cart-x"></i> Esgotado
                </button>
            <?php elseif (isAdmin()): ?>
                <p class="text-muted">Inicia sessão como cliente para comprar bilhetes.</p>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary">
                    Inicia sessão para comprar bilhetes
                </a>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>