<?php
declare(strict_types=1);

$tasques = $tasques ?? [];
$totalTasques = count($tasques);

$pageTitle = 'Llistat de Tasques';
require __DIR__ . '/../layouts/header.php';
?>

<nav aria-label="breadcrumb" class="fil-ariadna">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/">Inici</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Tasques</li>
    </ol>
</nav>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1" style="letter-spacing: -0.02em;">Llistat de Tasques</h1>
        <span class="resum-recompte">
            <i class="bi bi-check2-circle"></i>
            <span>Total: <strong><?= $totalTasques ?></strong> <?= $totalTasques === 1 ? 'tasca registrada' : 'tasques registrades' ?></span>
        </span>
    </div>

    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn boto-negre">
        <i class="bi bi-plus-lg me-1"></i>Nova tasca
    </a>
</div>

<div class="panell overflow-hidden">
    <?php if (empty($tasques)): ?>
        <div class="estat-buit">
            <i class="bi bi-inbox"></i>
            <h2 class="h6 fw-semibold text-dark mb-1">No hi ha cap tasca registrada</h2>
            <p class="small mb-3">Afegeix la primera tasca per començar a organitzar el llistat.</p>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn boto-negre boto-petit">
                <i class="bi bi-plus-lg me-1"></i>Crear tasca
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table taula-minimal">
                <thead>
                    <tr>
                        <th scope="col" style="width: 80px;">ID</th>
                        <th scope="col">Tasca</th>
                        <th scope="col" class="text-end" style="width: 210px;">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasques as $tasca): ?>
                        <?php
                        $id = (int) $tasca['id'];
                        $nom = (string) $tasca['nom'];
                        $nomEscapat = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
                        $nomJs = htmlspecialchars(json_encode($nom, JSON_UNESCAPED_UNICODE) ?: '""', ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td><span class="codi-id">#<?= $id ?></span></td>
                            <td class="fw-medium"><?= $nomEscapat ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>/edit"
                                       class="btn boto-suau boto-petit"
                                       title="Editar tasca">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </a>

                                    <form method="POST"
                                          action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>/delete"
                                          class="d-inline"
                                          onsubmit="return confirmarEliminacio(<?= $nomJs ?>);">
                                        <button type="submit" class="btn boto-perill-suau" title="Eliminar tasca">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
function confirmarEliminacio(nomTasca) {
    return confirm('Estàs segur que vols eliminar la tasca "' + nomTasca + '"?');
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
