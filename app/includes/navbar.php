<?php

require_once __DIR__ . '/../models/Message.php';

$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-calendar-event"></i> EventHub
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'events.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/events.php">Eventos</a>
                </li>
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'messages.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/messages.php">
                            Mensagens
                            <?php $unread = Message::unreadCount(); ?>
                            <?php if ($unread > 0): ?>
                                <span class="badge bg-danger"><?= $unread ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/contact.php">Contacto</a>
                    </li>
                <?php endif; ?>
                <?php if (isLoggedIn() && !isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'cart.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/cart.php">
                            <i class="bi bi-cart3"></i> Carrinho
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'] ?? '', '/admin/') ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/dashboard.php">
                            <i class="bi bi-speedometer2"></i> Painel Admin
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_name'] ?? 'Utilizador') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php">Meu Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php">Sair</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/login.php">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/register.php">Registar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>