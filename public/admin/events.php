<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Event.php';

requireAdmin();

$events = Event::all();

$pageTitle = 'Gerir Eventos';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-calendar-event"></i> Gerir Eventos</h1>
        <a href="<?= BASE_URL ?>/admin/event-form.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Novo Evento
        </a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Evento guardado com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Data</th>
                    <th>Local</th>
                    <th>Preço</th>
                    <th>Capacidade</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td>
                            <?= date('d/m/Y', strtotime($event['event_date'])) ?>
                            <?= date('H:i', strtotime($event['event_time'])) ?>
                        </td>
                        <td><?= htmlspecialchars($event['location']) ?></td>
                        <td><?= number_format((float) $event['ticket_price'], 2, ',', '.') ?> €</td>
                        <td><?= (int) $event['capacity'] ?></td>
                        <td>
                            <?php
                            $badge = match ($event['status']) {
                                'active'    => 'success',
                                'cancelled' => 'warning',
                                'deleted'   => 'secondary',
                                default     => 'secondary',
                            };
                            ?>
                            <span class="badge bg-<?= $badge ?>"><?= htmlspecialchars(ucfirst($event['status'])) ?></span>
                        </td>
                        <td class="text-nowrap">
                            <a href="<?= BASE_URL ?>/admin/event-form.php?id=<?= $event['id'] ?>"
                               class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($event['status'] === 'active'): ?>
                                <a href="<?= BASE_URL ?>/admin/event-status.php?id=<?= $event['id'] ?>&status=cancelled"
                                   class="btn btn-sm btn-outline-warning" title="Cancelar">
                                    <i class="bi bi-slash-circle"></i>
                                </a>
                            <?php elseif ($event['status'] === 'cancelled'): ?>
                                <a href="<?= BASE_URL ?>/admin/event-status.php?id=<?= $event['id'] ?>&status=active"
                                   class="btn btn-sm btn-outline-success" title="Reativar">
                                    <i class="bi bi-check-circle"></i>
                                </a>
                            <?php endif; ?>
                            <?php if ($event['status'] !== 'deleted'): ?>
                                <a href="<?= BASE_URL ?>/admin/event-status.php?id=<?= $event['id'] ?>&status=deleted"
                                   class="btn btn-sm btn-outline-danger btn-confirm-delete" title="Excluir">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>