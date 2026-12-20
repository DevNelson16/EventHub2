<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/User.php';

requireSuperAdmin();

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Introduza um email válido.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'A password deve ter pelo menos 6 caracteres.';
    }
    if ($password !== $confirm) {
        $errors[] = 'As passwords não coincidem.';
    }
    if (empty($errors) && User::findByEmail($email) !== null) {
        $errors[] = 'Já existe uma conta registada com este email.';
    }

    if (empty($errors)) {
        User::createAdmin($name, $email, $password);
        header('Location: ' . BASE_URL . '/admin/users.php?saved=1');
        exit;
    }
}

$pageTitle = 'Novo Administrador';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-person-badge"></i> Novo Administrador Secundário</h1>

    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i>
        Um administrador secundário consegue gerir eventos e compras, mas <strong>não</strong>
        pode aceder à gestão de utilizadores nem criar outros administradores.
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/admin-create.php" class="row g-3" novalidate>
        <div class="col-md-6">
            <label class="form-label" for="name">Nome completo</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="<?= htmlspecialchars($name) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" minlength="6" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="confirm_password">Confirmar Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Criar Administrador</button>
            <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>