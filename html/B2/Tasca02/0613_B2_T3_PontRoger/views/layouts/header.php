<?php
declare(strict_types=1);

// Calculem el basePath automàticament si el controlador no l'ha passat
if (!isset($basePath)) {
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
}

$pageTitle = $pageTitle ?? 'Gestió de Tasques';
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> · Mini MVC</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Estils propis -->
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">
            <i class="bi bi-check2-square fs-4"></i>
            <span>Gestió de Tasques</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menú de navegació">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentUri === $basePath . '/' || $currentUri === $basePath) ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">
                        <i class="bi bi-house-door me-1"></i>Inici
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentUri, '/tasques') && !str_contains($currentUri, '/create') ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques">
                        <i class="bi bi-list-task me-1"></i>Tasques
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($currentUri, '/tasques/create') ? 'active fw-semibold' : '' ?>"
                       href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create">
                        <i class="bi bi-plus-circle me-1"></i>Nova Tasca
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1 fade-in-up">
    <?php
    // Mostrem els missatges flash si la classe FlashMessages està carregada
    if (class_exists('FlashMessages')) {
        echo FlashMessages::render();
    }
    ?>
