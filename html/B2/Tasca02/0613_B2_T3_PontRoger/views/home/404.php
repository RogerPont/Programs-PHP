<?php
declare(strict_types=1);

http_response_code(404);
$pageTitle = '404 - Pàgina no trobada';
require __DIR__ . '/../layouts/header.php';
?>

<div class="row justify-content-center my-4">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="app-card overflow-hidden">
            <div class="bg-danger text-white px-4 py-3 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <h1 class="h5 mb-0 fw-semibold">404 - Pàgina no trobada</h1>
            </div>

            <div class="p-4 p-md-5 text-center">
                <div class="text-secondary mb-3">
                    <i class="bi bi-question-circle" style="font-size: 3.5rem;"></i>
                </div>
                <h2 class="h4 fw-bold mb-2">Aquesta pàgina o tasca no existeix</h2>
                <p class="text-secondary mb-4">
                    La ruta que busques no s'ha trobat o l'identificador de la tasca no correspon a cap registre de la base de dades.
                </p>

                <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="btn btn-primary btn-action">
                        <i class="bi bi-house-door me-1"></i>Tornar a l'Inici
                    </a>
                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn btn-outline-secondary btn-action">
                        <i class="bi bi-list-task me-1"></i>Veure Tasques
                    </a>
                </div>

                <div class="border-top pt-3 text-start small text-secondary">
                    <p class="fw-semibold mb-2 text-dark">Què pots fer?</p>
                    <ul class="mb-0 ps-3">
                        <li>Comprova que l'adreça URL estigui ben escrita.</li>
                        <li>Torna a la pàgina principal o accedeix al llistat de tasques.</li>
                        <li>Verifica que la tasca no hagi estat eliminada prèviament.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
