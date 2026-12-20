<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';

http_response_code(404);


$pageTitle = 'Página não encontrada';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5 text-center py-5">
    <i class="bi bi-signpost-2 text-primary" style="font-size: 4rem;"></i>
    <h1 class="display-4 fw-bold mt-3">404</h1>
    <p class="lead text-muted mb-4">
        A página que procuras não existe, foi movida ou o endereço está incorreto.
    </p>
    <div class="d-flex justify-content-center gap-2">
        <?php if (isAdmin()): ?>
            <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn btn-primary">
                <i class="bi bi-speedometer2"></i> Voltar ao Painel Admin
            </a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">
                <i class="bi bi-house"></i> Voltar ao início
            </a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/events.php" class="btn btn-outline-primary">
            <i class="bi bi-search"></i> Ver eventos
        </a>
    </div>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>