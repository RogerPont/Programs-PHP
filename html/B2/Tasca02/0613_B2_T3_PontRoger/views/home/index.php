<?php
declare(strict_types=1);

$pageTitle = 'Inici';
require __DIR__ . '/../layouts/header.php';
?>

<div class="panell p-4 p-md-5 mt-2" style="max-width: 680px;">
    <span class="etiqueta-kicker">Aplicació MVC · PHP natiu</span>
    <h1 class="display-6 fw-bold mb-3" style="letter-spacing: -0.03em;">
        Organitza les teves tasques amb simplicitat.
    </h1>
    <p class="text-secondary mb-4">
        Gestor de tasques amb arquitectura Model-Vista-Controlador, connexió a MySQL amb PDO, validació de formularis i missatges flash.
    </p>

    <div class="d-flex flex-wrap gap-2">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn boto-negre">
            <i class="bi bi-list-ul me-2"></i>Veure tasques
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn boto-suau">
            <i class="bi bi-plus-lg me-2"></i>Afegir nova tasca
        </a>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
