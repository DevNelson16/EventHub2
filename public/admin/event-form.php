<?php

declare(strict_types=1);

require_once __DIR__ . '/../../app/includes/auth.php';
require_once __DIR__ . '/../../app/models/Event.php';
require_once __DIR__ . '/../../app/includes/upload.php';

requireAdmin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$event = $id > 0 ? Event::findById($id) : null;

if ($id > 0 && $event === null) {
    header('Location: ' . BASE_URL . '/admin/events.php');
    exit;
}

$errors = [];
$data = [
    'title'        => $event['title'] ?? '',
    'description'  => $event['description'] ?? '',
    'event_date'   => $event['event_date'] ?? '',
    'event_time'   => $event['event_time'] ?? '',
    'location'     => $event['location'] ?? '',
    'ticket_price' => $event['ticket_price'] ?? '',
    'capacity'     => $event['capacity'] ?? '',
    'image'        => $event['image'] ?? null,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['title']        = trim($_POST['title'] ?? '');
    $data['description']  = trim($_POST['description'] ?? '');
    $data['event_date']   = trim($_POST['event_date'] ?? '');
    $data['event_time']   = trim($_POST['event_time'] ?? '');
    $data['location']     = trim($_POST['location'] ?? '');
    $data['ticket_price'] = $_POST['ticket_price'] ?? '';
    $data['capacity']     = $_POST['capacity'] ?? '';

    if ($data['title'] === '') {
        $errors[] = 'O título é obrigatório.';
    }
    if ($data['event_date'] === '') {
        $errors[] = 'A data é obrigatória.';
    }
    if ($data['event_time'] === '') {
        $errors[] = 'A hora é obrigatória.';
    }
    if ($data['location'] === '') {
        $errors[] = 'O local é obrigatório.';
    }
    if (!is_numeric($data['ticket_price']) || (float) $data['ticket_price'] < 0) {
        $errors[] = 'O preço do bilhete deve ser um número válido.';
    }
    if (!is_numeric($data['capacity']) || (int) $data['capacity'] < 1) {
        $errors[] = 'A capacidade deve ser um número inteiro maior que zero.';
    }

    
    if (isset($_POST['remove_image']) && $data['image']) {
        deleteEventImage($data['image']);
        $data['image'] = null;
    }

   
    $uploadedImage = handleEventImageUpload($errors);
    if ($uploadedImage !== null && $uploadedImage !== false) {
        deleteEventImage($data['image']);
        $data['image'] = $uploadedImage;
    } elseif ($uploadedImage === false) {
    
    }

    if (empty($errors)) {
        if ($event !== null) {
            Event::update($id, $data);
        } else {
            Event::create($data, (int) $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '/admin/events.php?saved=1');
        exit;
    }
}

$pageTitle = $event !== null ? 'Editar Evento' : 'Novo Evento';
require __DIR__ . '/../../app/includes/header.php';
require __DIR__ . '/../../app/includes/navbar.php';
?>
<main class="container my-5">
    <h1 class="h3 mb-4">
        <i class="bi bi-calendar-event"></i>
        <?= $event !== null ? 'Editar Evento' : 'Novo Evento' ?>
    </h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/admin/event-form.php<?= $id > 0 ? '?id=' . $id : '' ?>"
          class="row g-3" enctype="multipart/form-data" novalidate>
        <div class="col-12">
            <label class="form-label" for="image">Foto do evento</label>
            <?php if (!empty($data['image'])): ?>
                <div class="mb-2">
                    <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($data['image']) ?>"
                         alt="Foto atual" style="max-width: 220px;" class="img-thumbnail">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                        <label class="form-check-label small" for="remove_image">Remover esta foto</label>
                    </div>
                </div>
            <?php endif; ?>
            <input type="file" class="form-control" id="image" name="image" accept="image/png,image/jpeg,image/webp,image/gif">
            <div class="form-text">JPG, PNG, WEBP ou GIF, até 4 MB. Deixa em branco para manter a foto atual.</div>
        </div>
        <div class="col-md-8">
            <label class="form-label" for="title">Título</label>
            <input type="text" class="form-control" id="title" name="title"
                   value="<?= htmlspecialchars($data['title']) ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="location">Local</label>
            <input type="text" class="form-control" id="location" name="location"
                   value="<?= htmlspecialchars($data['location']) ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label" for="description">Descrição</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($data['description']) ?></textarea>
        </div>

        <div class="col-md-3">
            <label class="form-label" for="event_date">Data</label>
            <input type="date" class="form-control" id="event_date" name="event_date"
                   value="<?= htmlspecialchars($data['event_date']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="event_time">Hora</label>
            <input type="time" class="form-control" id="event_time" name="event_time"
                   value="<?= htmlspecialchars($data['event_time']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="ticket_price">Preço do bilhete (€)</label>
            <input type="number" step="0.01" min="0" class="form-control" id="ticket_price" name="ticket_price"
                   value="<?= htmlspecialchars((string) $data['ticket_price']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="capacity">Capacidade</label>
            <input type="number" min="1" class="form-control" id="capacity" name="capacity"
                   value="<?= htmlspecialchars((string) $data['capacity']) ?>" required>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
            <a href="<?= BASE_URL ?>/admin/events.php" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</main>
<?php require __DIR__ . '/../../app/includes/footer.php'; ?>