<?php

declare(strict_types=1);

/**
 * public/contact.php
 *
 * Página de contacto do EventHub.
 *
 * Utilizadores autenticados podem enviar mensagens.
 * Convidados não podem enviar mensagens e recebem uma indicação
 * para iniciar sessão.
 */

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/includes/auth.php';
require_once __DIR__ . '/../app/models/Mailer.php';
require_once __DIR__ . '/../app/models/Message.php';

if (isAdmin()) {
    header('Location: ' . BASE_URL . '/admin/messages.php');
    exit;
}

$errors = [];
$sent = false;

$name = '';
$email = '';
$subject = '';
$message = '';

/*
 * Apenas utilizadores autenticados podem enviar mensagens.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'O nome é obrigatório.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Introduza um email válido.';
    }

    if ($subject === '') {
        $errors[] = 'O assunto é obrigatório.';
    }

    if ($message === '') {
        $errors[] = 'A mensagem é obrigatória.';
    }

    if (empty($errors)) {

        try {

            // Guarda sempre a mensagem na BD — é isto que o admin vê no
            // painel ("Mensagens"). O email é só um aviso extra e não
            // impede o envio se o SMTP local não estiver configurado.
            Message::create((int) $_SESSION['user_id'], $name, $email, $subject, $message);

            $html =
                '<p><strong>Nova mensagem de contacto no EventHub</strong></p>' .
                '<p><strong>Nome:</strong> ' . htmlspecialchars($name) . '</p>' .
                '<p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>' .
                '<p><strong>Assunto:</strong> ' . htmlspecialchars($subject) . '</p>' .
                '<p><strong>Mensagem:</strong><br>' .
                nl2br(htmlspecialchars($message)) .
                '</p>';

            $body = Mailer::wrapLayout(
                'Nova mensagem de contacto',
                $html
            );

            Mailer::send(
                ADMIN_EMAIL,
                'EventHub — Contacto: ' . $subject,
                $body
            );

            $sent = true;

            $name = '';
            $email = '';
            $subject = '';
            $message = '';
        } catch (Throwable $e) {

            $errors[] = 'Não foi possível enviar a mensagem. Tente novamente mais tarde.';
        }
    }
}

$pageTitle = 'Contacto';

require_once __DIR__ . '/../app/includes/header.php';
require_once __DIR__ . '/../app/includes/navbar.php';

?>

<main class="container my-5">

    <?php if (!isLoggedIn()): ?>

        <!-- Área apresentada aos convidados -->

        <div class="row justify-content-center">

            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm text-center">

                    <div class="card-body p-5">

                        <i class="bi bi-lock fs-1 text-primary"></i>

                        <h1 class="h3 mt-3 mb-3">
                            Login necessário
                        </h1>

                        <p class="text-muted mb-4">
                            Para enviar uma mensagem ao administrador,
                            precisa de iniciar sessão na sua conta.
                        </p>

                        <a
                            href="<?= BASE_URL ?>/login.php"
                            class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Fazer login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    <?php else: ?>

        <!-- Formulário para utilizadores autenticados -->

        <div class="row justify-content-center">

            <div class="col-md-8 col-lg-6">

                <h1 class="h3 mb-4">
                    <i class="bi bi-envelope"></i>
                    Contacto
                </h1>

                <p class="text-muted">
                    Tem alguma dúvida ou encontrou algum erro no site?
                    Envie-nos uma mensagem e o administrador será notificado.
                </p>

                <?php if ($sent): ?>

                    <div
                        class="alert alert-success alert-dismissible fade show"
                        role="alert">
                        <i class="bi bi-check-circle"></i>
                        Mensagem enviada com sucesso!
                        Entraremos em contacto brevemente.

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Fechar"></button>
                    </div>

                <?php endif; ?>

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger" role="alert">

                        <ul class="mb-0">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>

                <form
                    method="POST"
                    action="<?= BASE_URL ?>/contact.php"
                    class="card shadow-sm"
                    novalidate>

                    <div class="card-body p-4">

                        <div class="mb-3">

                            <label
                                class="form-label"
                                for="name">
                                Nome
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                value="<?= htmlspecialchars($name) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label
                                class="form-label"
                                for="email">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($email) ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label
                                class="form-label"
                                for="subject">
                                Assunto
                            </label>

                            <select
                                class="form-select"
                                id="subject"
                                name="subject"
                                required>

                                <option value="">
                                    Selecione um assunto
                                </option>

                                <option
                                    value="Dúvida"
                                    <?= $subject === 'Dúvida' ? 'selected' : '' ?>>
                                    Dúvida
                                </option>

                                <option
                                    value="Reportar um erro/problema"
                                    <?= $subject === 'Reportar um erro/problema' ? 'selected' : '' ?>>
                                    Reportar um erro/problema
                                </option>

                                <option
                                    value="Sugestão"
                                    <?= $subject === 'Sugestão' ? 'selected' : '' ?>>
                                    Sugestão
                                </option>

                                <option>
                                    value="Outro"
                                    <?= $subject === 'Outro' ? 'selected' : '' ?>
                                    Outro
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label
                                class="form-label"
                                for="message">
                                Mensagem
                            </label>

                            <textarea
                                class="form-control"
                                id="message"
                                name="message"
                                rows="5"
                                required><?= htmlspecialchars($message) ?></textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">
                            <i class="bi bi-send"></i>
                            Enviar mensagem
                        </button>

                    </div>

                </form>

            </div>

        </div>

    <?php endif; ?>

</main>

<?php require_once __DIR__ . '/../app/includes/footer.php'; ?>