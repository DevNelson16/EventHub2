<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/User.php';

requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$user = $id > 0 ? User::findById($id) : null;

if ($user === null) {
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$errors = [];
$data = [
    'name'   => $user['name'],
    'email'  => $user['email'],
    'role'   => $user['role'],
    'status' => $user['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name']   = trim($_POST['name'] ?? '');
    $data['email']  = trim($_POST['email'] ?? '');
    $data['role']   = $_POST['role'] ?? 'client';
    $data['status'] = $_POST['status'] ?? 'active';

    if ($data['name'] === '') {
        $errors[] = 'O nome é obrigatório.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Introduza um email válido.';
    }
    if (!in_array($data['role'], ['client', 'admin'], true)) {
        $errors[] = 'Perfil inválido.';
    }
    if (!in_array($data['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Estado inválido.';
    }


    if ((int) $id === (int) $_SESSION['user_id'] && ($data['role'] !== 'admin' || $data['status'] !== 'active')) {
        $errors[] = 'Não podes remover as tuas próprias permissões de administrador.';
    }

    if (empty($errors)) {
        User::updateByAdmin($id, $data['name'], $data['email'], $data['role'], $data['status']);
        header('Location: ' . BASE_URL . '/admin/users.php?saved=1');
        exit;
    }
}

$pageTitle = 'Editar Utilizador';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4"><i class="bi bi-person"></i> Editar Utilizador</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/user-form.php?id=<?= $id ?>" class="row g-3" novalidate>
        <div class="col-md-6">
            <label class="form-label" for="name">Nome</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="<?= htmlspecialchars($data['name']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?= htmlspecialchars($data['email']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="role">Perfil</label>
            <select class="form-select" id="role" name="role">
                <option value="client" <?= $data['role'] === 'client' ? 'selected' : '' ?>>Cliente</option>
                <option value="admin" <?= $data['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="status">Estado</label>
            <select class="form-select" id="status" name="status">
                <option value="active" <?= $data['status'] === 'active' ? 'selected' : '' ?>>Ativo</option>
                <option value="inactive" <?= $data['status'] === 'inactive' ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
            <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>