<?php
declare(strict_types=1);

http_response_code(404);
$pageTitle = '404 - Pàgina no trobada';
require __DIR__ . '/../layouts/header.php';
?>

<div class="panell p-4 p-md-5 my-2">
    <div class="numero-404 mb-3">404</div>
    <h1 class="h4 fw-bold mb-2">Aquesta pàgina o tasca no existeix</h1>
    <p class="text-secondary mb-4" style="max-width: 520px;">
        La ruta sol·licitada no s'ha trobat o l'identificador de la tasca no correspon a cap registre de la base de dades.
    </p>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="btn boto-negre">
            <i class="bi bi-house me-1"></i>Tornar a l'inici
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn boto-suau">
            <i class="bi bi-list-ul me-1"></i>Anar a tasques
        </a>
    </div>

    <div class="pt-3 border-top small text-secondary">
        <span class="fw-semibold text-dark">Comprova:</span> que l'URL estigui ben escrita o que la tasca no hagi estat eliminada.
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
