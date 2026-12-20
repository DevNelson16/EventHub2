<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Purchase.php';

requireLogin();

$userId = (int) $_SESSION['user_id'];
$user = User::findById($userId);

$errors = [];
$saved = false;
$passwordErrors = [];
$passwordSaved = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form']) && $_POST['form'] === 'password') {
    $currentPassword = (string) ($_POST['current_password'] ?? '');
    $newPassword     = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($currentPassword === '' || !User::verifyPassword($currentPassword, $user['password_hash'])) {
        $passwordErrors[] = 'A palavra-passe atual está incorreta.';
    }
    if (strlen($newPassword) < 6) {
        $passwordErrors[] = 'A nova palavra-passe deve ter pelo menos 6 caracteres.';
    }
    if ($newPassword !== $confirmPassword) {
        $passwordErrors[] = 'A confirmação não coincide com a nova palavra-passe.';
    }

    if (empty($passwordErrors)) {
        User::updatePassword($userId, $newPassword);
        $passwordSaved = true;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = isAdmin() ? trim($_POST['email'] ?? '') : $user['email'];

    if ($name === '') {
        $errors[] = 'O nome é obrigatório.';
    }

    if (isAdmin()) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Introduza um email válido.';
        } elseif (empty($errors)) {
            $existing = User::findByEmail($email);
            if ($existing !== null && (int) $existing['id'] !== $userId) {
                $errors[] = 'Já existe uma conta registada com este email.';
            }
        }
    }

    if (empty($errors)) {
        User::updateProfile($userId, $name, $phone ?: null);
        if (isAdmin() && $email !== $user['email']) {
            User::updateOwnEmail($userId, $email);
        }
        $_SESSION['user_name'] = $name; // manter o navbar atualizado
        $user = User::findById($userId);
        $saved = true;
    }
}

$recentPurchases = array_slice(
    isAdmin() ? [] : Purchase::historyForUser($userId),
    0,
    3
);

$pageTitle = 'Meu Perfil';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-person-circle"></i> Meu Perfil</h1>

    <?php if ($saved): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Dados atualizados com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Dados Pessoais</h2>
                    <form method="POST" action="<?= BASE_URL ?>/profile.php">
                        <div class="mb-3">
                            <label class="form-label" for="name">Nome</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <?php if (isAdmin()): ?>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= htmlspecialchars($user['email']) ?>" required>
                            <?php else: ?>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                <div class="form-text">O email não pode ser alterado. Contacta o administrador se precisares de o mudar.</div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Telefone</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Alterações
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-shield-lock"></i> Alterar Palavra-passe</h2>

                    <?php if ($passwordSaved): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            Palavra-passe atualizada com sucesso!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($passwordErrors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($passwordErrors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/profile.php">
                        <input type="hidden" name="form" value="password">
                        <div class="mb-3">
                            <label class="form-label" for="current_password">Palavra-passe atual</label>
                            <input type="password" class="form-control" id="current_password"
                                   name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="new_password">Nova palavra-passe</label>
                            <input type="password" class="form-control" id="new_password"
                                   name="new_password" minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="confirm_password">Confirmar nova palavra-passe</label>
                            <input type="password" class="form-control" id="confirm_password"
                                   name="confirm_password" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-key"></i> Alterar Palavra-passe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <?php if (!isAdmin()): ?>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0">Últimas Compras</h2>
                            <a href="<?= BASE_URL ?>/purchase-history.php" class="small">Ver tudo</a>
                        </div>

                        <?php if (empty($recentPurchases)): ?>
                            <p class="text-muted mb-0">Ainda não fizeste nenhuma compra.</p>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($recentPurchases as $p): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span>
                                            Compra #<?= $p['id'] ?> —
                                            <?= date('d/m/Y', strtotime($p['purchased_at'])) ?>
                                        </span>
                                        <strong><?= number_format((float) $p['total_amount'], 2, ',', '.') ?> €</strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>