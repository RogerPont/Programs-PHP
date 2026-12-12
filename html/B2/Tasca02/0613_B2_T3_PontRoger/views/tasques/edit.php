<?php
declare(strict_types=1);

// Dades de la tasca a editar rebudes del controlador
$id = (int) ($tasca['id'] ?? 0);
$errorNom = $errors['nom'] ?? ($error ?? null);
$valorNom = $old['nom'] ?? ($nom ?? ($tasca['nom'] ?? ''));

$pageTitle = 'Editar Tasca #' . $id;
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
        <li class="breadcrumb-item active" aria-current="page">Editar Tasca #<?= $id ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-7">
        <div class="mb-3">
            <h1 class="h3 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-warning"></i>
                <span>Editar Tasca</span>
            </h1>
            <p class="text-secondary mb-0">Modifica la informació de la tasca seleccionada.</p>
        </div>

        <div class="app-card overflow-hidden">
            <div class="bg-warning text-dark px-4 py-3 d-flex align-items-center gap-2">
                <i class="bi bi-card-heading"></i>
                <span class="fw-semibold">Tasca #<?= $id ?></span>
            </div>

            <div class="p-4">
                <form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label fw-semibold">
                            <i class="bi bi-tag me-1 text-warning"></i>Nom de la Tasca <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            maxlength="255"
                            required
                            autofocus
                            placeholder="Escriu el nou nom de la tasca..."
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
                        <button type="submit" class="btn btn-warning text-dark fw-semibold btn-action">
                            <i class="bi bi-save me-1"></i>Actualitzar Tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
