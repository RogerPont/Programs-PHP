<?php
declare(strict_types=1);

$pageTitle = 'Inici';
require __DIR__ . '/../layouts/header.php';
?>

<section class="app-card p-4 p-md-5 text-center mb-4">
    <div class="mb-3 text-primary">
        <i class="bi bi-check2-square" style="font-size: 3.25rem;"></i>
    </div>
    <h1 class="display-6 fw-bold mb-2">Mini MVC</h1>
    <p class="lead text-secondary mb-4">
        Gestor de Tasques desenvolupat amb PHP natiu, patró Model-Vista-Controlador, PDO i Bootstrap 5.
    </p>
    <div class="d-flex justify-content-center flex-wrap gap-3">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn btn-primary btn-lg px-4 btn-action">
            <i class="bi bi-list-ul me-2"></i>Veure Tasques
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn btn-success btn-lg px-4 btn-action">
            <i class="bi bi-plus-circle me-2"></i>Nova Tasca
        </a>
    </div>
</section>

<section class="row g-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="app-card feature-card h-100 p-4 text-center">
            <div class="feature-icon bg-primary-subtle text-primary mb-3">
                <i class="bi bi-eye"></i>
            </div>
            <h2 class="h6 fw-bold">Visualitzar</h2>
            <p class="text-secondary small mb-0">Consulta el llistat complet de tasques registrades a la base de dades.</p>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="app-card feature-card h-100 p-4 text-center">
            <div class="feature-icon bg-success-subtle text-success mb-3">
                <i class="bi bi-plus-square"></i>
            </div>
            <h2 class="h6 fw-bold">Crear</h2>
            <p class="text-secondary small mb-0">Afegeix noves tasques amb validació de dades i missatges flash.</p>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="app-card feature-card h-100 p-4 text-center">
            <div class="feature-icon bg-warning-subtle text-warning mb-3">
                <i class="bi bi-pencil-square"></i>
            </div>
            <h2 class="h6 fw-bold">Editar</h2>
            <p class="text-secondary small mb-0">Modifica el nom de qualsevol tasca existent de manera segura.</p>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
        <div class="app-card feature-card h-100 p-4 text-center">
            <div class="feature-icon bg-danger-subtle text-danger mb-3">
                <i class="bi bi-trash3"></i>
            </div>
            <h2 class="h6 fw-bold">Eliminar</h2>
            <p class="text-secondary small mb-0">Esborra tasques completades amb confirmació prèvia de seguretat.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
