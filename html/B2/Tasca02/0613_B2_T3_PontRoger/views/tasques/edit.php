<?php
declare(strict_types=1);

$id = (int) ($tasca['id'] ?? 0);
$errorNom = $errors['nom'] ?? ($error ?? null);
$valorNom = $old['nom'] ?? ($nom ?? ($tasca['nom'] ?? ''));

$pageTitle = 'Editar Tasca #' . $id;
require __DIR__ . '/../layouts/header.php';
?>

<nav aria-label="breadcrumb" class="fil-ariadna">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">Inici</a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques">Tasques</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Editar #<?= $id ?></li>
    </ol>
</nav>

<div class="row g-4 align-items-start">
    <div class="col-12 col-lg-4">
        <span class="etiqueta-kicker">Edició · Registre #<?= $id ?></span>
        <h1 class="h3 fw-bold mb-2" style="letter-spacing: -0.02em;">Editar Tasca</h1>
        <p class="text-secondary small mb-0">
            Modifica el nom de la tasca seleccionada i desa els canvis. El camp no pot quedar buit (màxim 255 caràcters).
        </p>
    </div>

    <div class="col-12 col-lg-8">
        <div class="panell p-4">
            <form method="POST" action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>" novalidate>
                <div class="mb-4">
                    <label for="nom" class="form-label fw-semibold small text-uppercase text-secondary" style="letter-spacing: 0.04em;">
                        Nom de la tasca <span class="text-danger">*</span>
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
                        class="form-control <?= $errorNom ? 'is-invalid' : '' ?>"
                    >
                    <?php if ($errorNom): ?>
                        <div class="invalid-feedback d-block mt-2">
                            <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars((string) $errorNom, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques" class="btn boto-suau">
                        Cancel·lar
                    </a>
                    <button type="submit" class="btn boto-negre">
                        <i class="bi bi-check2 me-1"></i>Actualitzar tasca
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
