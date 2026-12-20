<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Message.php';

requireAdmin();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_read_id'])) {
    Message::markAsRead((int) $_POST['mark_read_id']);
    header('Location: ' . BASE_URL . '/admin/messages.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    Message::delete((int) $_POST['delete_id']);
    header('Location: ' . BASE_URL . '/admin/messages.php');
    exit;
}

$messages = Message::all();

$pageTitle = 'Mensagens de Contacto';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-envelope"></i> Mensagens de Contacto</h1>

    <?php if (empty($messages)): ?>
        <div class="alert alert-info">Ainda não há mensagens de clientes.</div>
    <?php else: ?>
        <div class="accordion" id="messagesAccordion">
            <?php foreach ($messages as $msg): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#m<?= $msg['id'] ?>">
                            <div class="d-flex justify-content-between w-100 me-3 flex-wrap gap-2">
                                <span>
                                    <?php if (!$msg['is_read']): ?>
                                        <span class="badge bg-danger">Novo</span>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($msg['subject']) ?> —
                                    <?= htmlspecialchars($msg['name']) ?>
                                    (<?= htmlspecialchars($msg['email']) ?>)
                                </span>
                                <span class="text-muted small">
                                    <?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?>
                                </span>
                            </div>
                        </button>
                    </h2>
                    <div id="m<?= $msg['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#messagesAccordion">
                        <div class="accordion-body">
                            <p style="white-space: pre-wrap;"><?= htmlspecialchars($msg['message']) ?></p>

                            <div class="d-flex gap-2">
                                <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-reply"></i> Responder por email
                                </a>

                                <?php if (!$msg['is_read']): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/admin/messages.php">
                                        <input type="hidden" name="mark_read_id" value="<?= $msg['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-check2"></i> Marcar como lida
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form method="POST" action="<?= BASE_URL ?>/admin/messages.php"
                                      onsubmit="return confirm('Excluir esta mensagem?');">
                                    <input type="hidden" name="delete_id" value="<?= $msg['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>