<?php

declare(strict_types=1);


function handleEventImageUpload(array &$errors): string|false|null
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return null; 
    }

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Ocorreu um erro ao enviar a imagem. Tenta novamente.';
        return false;
    }

    $maxBytes = 4 * 1024 * 1024; 
    if ($_FILES['image']['size'] > $maxBytes) {
        $errors[] = 'A imagem não pode exceder 4 MB.';
        return false;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    $mime = mime_content_type($_FILES['image']['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'A imagem deve ser JPG, PNG, WEBP ou GIF.';
        return false;
    }

    if (!is_dir(EVENT_IMAGE_DIR) && !mkdir(EVENT_IMAGE_DIR, 0775, true) && !is_dir(EVENT_IMAGE_DIR)) {
        $errors[] = 'Não foi possível preparar a pasta de imagens no servidor.';
        return false;
    }

    $filename = uniqid('event_', true) . '.' . $allowed[$mime];
    $destination = EVENT_IMAGE_DIR . '/' . $filename;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
        $errors[] = 'Não foi possível guardar a imagem no servidor.';
        return false;
    }

    return 'events/' . $filename;
}

function deleteEventImage(?string $relativePath): void
{
    if ($relativePath === null || $relativePath === '') {
        return;
    }
    $fullPath = __DIR__ . '/../../public/assets/img/' . $relativePath;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}