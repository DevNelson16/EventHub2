<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Event.php';
require_once __DIR__ . '/../app/models/Cart.php';

$events = Event::recent(6);

$pageTitle = 'Início';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>

<div class="bg-dark text-white py-5">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold">Encontra o teu próximo evento</h1>
        <p class="lead">Compra bilhetes para concertos, conferências e muito mais, tudo num só lugar.</p>
        <a href="<?= BASE_URL ?>/events.php" class="btn btn-warning btn-lg mt-2">
            <i class="bi bi-search"></i> Ver todos os eventos
        </a>
    </div>
</div>

<main class="container my-5">
    <h2 class="h4 mb-4">Próximos eventos</h2>

    <?php if (empty($events)): ?>
        <div class="alert alert-info">
            De momento não há eventos disponíveis. Volta a visitar-nos em breve!
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($events as $event):
                $available = Cart::availableForEvent((int) $event['id'], (int) $event['capacity']);
            ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm card-event">
                        <div class="position-relative">
                            <img src="<?= $event['image'] ? BASE_URL . '/assets/img/' . htmlspecialchars($event['image']) : 'https://picsum.photos/seed/event' . (int) $event['id'] . '/400/200' ?>"
                                 class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
                            <?php if ($available < 1): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Esgotado</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h3 class="h5 card-title"><?= htmlspecialchars($event['title']) ?></h3>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-calendar3"></i>
                                <?= date('d/m/Y', strtotime($event['event_date'])) ?>
                                às <?= date('H:i', strtotime($event['event_time'])) ?>
                            </p>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['location']) ?>
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="fw-bold">
                                    <?= number_format((float) $event['ticket_price'], 2, ',', '.') ?> €
                                </span>
                                <a href="<?= BASE_URL ?>/event-details.php?id=<?= $event['id'] ?>"
                                   class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>