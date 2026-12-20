<?php
/**
 * public/admin/users.php
 * Listagem de todos os utilizadores, com opções para editar e excluir.
 */
declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/User.php';

requireSuperAdmin();

$users = User::all();

$pageTitle = 'Gerir Utilizadores';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="bi bi-people"></i> Gerir Utilizadores</h1>
        <a href="<?= BASE_URL ?>/admin/admin-create.php" class="btn btn-primary">
            <i class="bi bi-person-badge"></i> Novo Administrador
        </a>
    </div>

    <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Utilizador guardado com sucesso!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Perfil</th>
                    <th>Estado</th>
                    <th>Registado em</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
                        <td>
                            <?php
                            $roleBadge = match ($u['role']) {
                                'super_admin' => ['bg-danger', 'Admin Principal'],
                                'admin'       => ['bg-dark', 'Administrador'],
                                default       => ['bg-primary', 'Cliente'],
                            };
                            ?>
                            <span class="badge <?= $roleBadge[0] ?>"><?= $roleBadge[1] ?></span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $u['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= $u['status'] === 'active' ? 'Ativo' : 'Inativo' ?>
                            </span>
                        </td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td class="text-nowrap">
                            <a href="<?= BASE_URL ?>/admin/user-form.php?id=<?= $u['id'] ?>"
                               class="btn btn-sm btn-outline-secondary" title="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ((int) $u['id'] !== (int) $_SESSION['user_id'] && $u['role'] !== 'super_admin'): ?>
                                <a href="<?= BASE_URL ?>/admin/user-delete.php?id=<?= $u['id'] ?>"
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