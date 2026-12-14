<?php
declare(strict_types=1);

if (!isset($basePath)) {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
}

$pageTitle = $pageTitle ?? 'Gestió de Tasques';
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$esInici = ($currentUri === $basePath . '/' || $currentUri === $basePath);
$esCrear = str_contains($currentUri, '/tasques/create');
$esTasques = str_contains($currentUri, '/tasques') && !$esCrear;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · Gestor de Tasques</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Estils minimalistes propis -->
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
</head>
<body>

<div class="marc-app">
    <!-- Barra lateral fixa (escriptori) -->
    <aside class="barra-lateral">
        <a class="marca-app" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">
            <span class="marca-icona"><i class="bi bi-check2"></i></span>
            <span>
                <span class="marca-nom">Tasques</span>
                <span class="marca-subtitol">Mini MVC · PHP 8</span>
            </span>
        </a>

        <div class="titol-seccio-nav">Espai de treball</div>
        <nav class="nav-lateral">
            <a class="enllac-nav <?= $esInici ? 'actiu' : '' ?>" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">
                <i class="bi bi-house"></i>
                <span>Inici</span>
            </a>
            <a class="enllac-nav <?= $esTasques ? 'actiu' : '' ?>" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques">
                <i class="bi bi-list-ul"></i>
                <span>Totes les tasques</span>
            </a>
            <a class="enllac-nav <?= $esCrear ? 'actiu' : '' ?>" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create">
                <i class="bi bi-plus-lg"></i>
                <span>Nova tasca</span>
            </a>
        </nav>
    </aside>

    <!-- Barra superior només per a mòbil -->
    <div class="barra-mobil">
        <a class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-semibold" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">
            <span class="marca-icona"><i class="bi bi-check2"></i></span>
            <span>Tasques</span>
        </a>
        <div class="d-flex gap-2">
            <a class="btn boto-suau boto-petit" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques">Tasques</a>
            <a class="btn boto-negre boto-petit" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create">+ Nova</a>
        </div>
    </div>

    <!-- Espai principal + peu de pàgina -->
    <div class="zona-principal">
        <main class="contingut-principal animacio-entrada">
            <?php
            if (class_exists('FlashMessages')) {
                echo FlashMessages::render();
            }
            ?>
