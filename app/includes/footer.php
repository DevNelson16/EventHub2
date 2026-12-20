<footer class="bg-dark text-light py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">
            <i class="bi bi-calendar-event"></i> <strong>EventHub</strong>
            — Sistema de Gestão de Eventos e Bilhetes
        </p>
        <p class="mb-0 small text-secondary">
            &copy; <?= date('Y') ?> &mdash;
            Desenvolvido por Nelson Geovetty Jaime
        </p>
        <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
            <p class="mb-0 small text-secondary">
                Sessão iniciada como <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></strong>
            </p>
        <?php endif; ?>
        <p class="mb-0 small text-secondary">
            <?php if (function_exists('isAdmin') && isAdmin()): ?>
                <a href="<?= BASE_URL ?>/admin/messages.php" class="text-secondary">Mensagens</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/contact.php" class="text-secondary">Contacto</a>
            <?php endif; ?>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>