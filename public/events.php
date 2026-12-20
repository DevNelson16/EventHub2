<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Event.php';
require_once __DIR__ . '/../app/models/Cart.php';

$query = trim($_GET['q'] ?? '');
$date  = trim($_GET['date'] ?? '');

$events = Event::search($query, $date);

$pageTitle = 'Eventos';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4">Todos os Eventos</h1>

   
    <form method="GET" action="<?= BASE_URL ?>/events.php" class="row g-2 mb-4">
        <div class="col-sm-6 col-md-5">
            <input type="text" name="q" class="form-control" placeholder="Pesquisar por título..."
                   value="<?= htmlspecialchars($query) ?>">
        </div>
        <div class="col-sm-4 col-md-3">
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($date) ?>">
        </div>
        <div class="col-sm-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Pesquisar
            </button>
        </div>
        <?php if ($query !== '' || $date !== ''): ?>
            <div class="col-auto">
                <a href="<?= BASE_URL ?>/events.php" class="btn btn-outline-secondary">Limpar</a>
            </div>
        <?php endif; ?>
    </form>

    <?php if (empty($events)): ?>
        <div class="alert alert-info">Nenhum evento encontrado com esses critérios.</div>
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
                            <h2 class="h5 card-title"><?= htmlspecialchars($event['title']) ?></h2>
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