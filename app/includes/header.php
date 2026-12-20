<?php
$pageTitle = $pageTitle ?? 'EventHub';
?>
<!DOCTYPE html>
<html lang="pt-PT">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | EventHub</title>
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Descubra e compre bilhetes para os melhores eventos com o EventHub. Encontre concertos, espetáculos e mais.') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($pageKeywords ?? 'eventos, bilhetes, concertos, compra de bilhetes online') ?>">
    <meta name="robots" content="<?= $pageRobots ?? 'index, follow' ?>">
    <meta name="author" content="EventHub">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl ?? (BASE_URL . $_SERVER['REQUEST_URI'])) ?>">
    <meta property="og:type" content="<?= $ogType ?? 'website' ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?> | EventHub">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription ?? 'Descubra e compre bilhetes para os melhores eventos com o EventHub.') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage ?? BASE_URL . '/assets/img/og-default.jpg') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl ?? (BASE_URL . $_SERVER['REQUEST_URI'])) ?>">
    <meta property="og:site_name" content="EventHub">
    <meta property="og:locale" content="pt_PT">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle) ?> | EventHub">
    <meta name="twitter:description" content="<?= htmlspecialchars($pageDescription ?? 'Descubra e compre bilhetes para os melhores eventos com o EventHub.') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage ?? BASE_URL . '/assets/img/og-default.jpg') ?>">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/img/favicon.png">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <?php if (!empty($structuredData)): ?>
        <script type="application/ld+json">
            <?= json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
        </script>
    <?php endif; ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>