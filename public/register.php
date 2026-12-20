<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/User.php';


if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$errors = [];
$name = $email = $phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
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
        $userId = User::create($name, $email, $password, $phone ?: null);
        $user = User::findById($userId);
        loginUser($user);
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

$pageTitle = 'Registar';
require __DIR__ . '/../app/includes/header.php';
require __DIR__ . '/../app/includes/navbar.php';
?>
<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-center">Criar Conta</h1>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/register.php" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="name">Nome completo</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= htmlspecialchars($name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="phone">Telefone (opcional)</label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                   value="<?= htmlspecialchars($phone) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="confirm_password">Confirmar Password</label>
                            <input type="password" class="form-control" id="confirm_password"
                                   name="confirm_password" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Registar</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        Já tem conta? <a href="<?= BASE_URL ?>/login.php">Entrar</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/../app/includes/footer.php'; ?>