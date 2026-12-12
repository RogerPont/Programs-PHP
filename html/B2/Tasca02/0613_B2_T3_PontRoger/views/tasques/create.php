<?php
declare(strict_types=1);

// Suportem tant $errors['nom'] com $error, i tant $old['nom'] com $nom
$errorNom = $errors['nom'] ?? ($error ?? null);
$valorNom = $old['nom'] ?? ($nom ?? '');

$pageTitle = 'Nova Tasca';
require __DIR__ . '/../layouts/header.php';
?>

<nav aria-label="breadcrumb" class="breadcrumb-wrapper">
    <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Inici
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="text-decoration-none">Tasques</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Nova Tasca</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="mb-3">
            <h1 class="h3 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle text-success"></i>
                <span>Nova Tasca</span>
            </h1>
            <p class="text-secondary mb-0">Afegeix una nova tasca al llistat.</p>
        </div>

        <div class="app-card overflow-hidden">
            <div class="bg-success text-white px-4 py-3 d-flex align-items-center gap-2">
                <i class="bi bi-card-text"></i>
                <span class="fw-semibold">Informació de la Tasca</span>
            </div>

            <div class="p-4">
                <form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">
                            <i class="bi bi-tag me-1 text-success"></i>Nom de la Tasca <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            maxlength="255"
                            required
                            autofocus
                            placeholder="Escriu el nom de la tasca..."
                            value="<?= htmlspecialchars((string) $valorNom, ENT_QUOTES, 'UTF-8') ?>"
                            class="form-control form-control-lg <?= $errorNom ? 'is-invalid' : '' ?>"
                        >
                        <?php if ($errorNom): ?>
                            <div class="invalid-feedback d-block">
                                <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars((string) $errorNom, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-text">Obligatori. Màxim 255 caràcters.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn btn-outline-secondary btn-action">
                            <i class="bi bi-x-lg me-1"></i>Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-success btn-action">
                            <i class="bi bi-check-lg me-1"></i>Guardar Tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
