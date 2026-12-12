<?php
declare(strict_types=1);

// Llista de tasques rebuda del controlador
$tasques = $tasques ?? [];
$totalTasques = count($tasques);

$pageTitle = 'Llistat de Tasques';
require __DIR__ . '/../layouts/header.php';
?>

<nav aria-label="breadcrumb" class="breadcrumb-wrapper">
    <ol class="breadcrumb mb-0 small">
        <li class="breadcrumb-item">
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/" class="text-decoration-none">
                <i class="bi bi-house-door me-1"></i>Inici
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Tasques</li>
    </ol>
</nav>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
    <h1 class="h3 fw-bold mb-0 d-flex align-items-center gap-2">
        <i class="bi bi-list-check text-primary"></i>
        <span>Llistat de Tasques</span>
    </h1>
    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn btn-success btn-action">
        <i class="bi bi-plus-circle me-1"></i>Nova Tasca
    </a>
</div>

<div class="app-card overflow-hidden">
    <?php if (empty($tasques)): ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <h2 class="h5 fw-semibold text-dark">No hi ha cap tasca registrada</h2>
            <p class="mb-4">Quan creïs una nova tasca apareixerà aquí llistada.</p>
            <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/create" class="btn btn-primary btn-action">
                <i class="bi bi-plus-circle me-1"></i>Crear la primera tasca
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-tasques">
                <thead>
                    <tr>
                        <th scope="col" style="width: 90px;">ID</th>
                        <th scope="col">Nom de la Tasca</th>
                        <th scope="col" class="text-end" style="width: 170px;">Accions</th>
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
                            <td>
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">
                                    #<?= $id ?>
                                </span>
                            </td>
                            <td class="fw-medium"><?= $nomEscapat ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>/edit"
                                       class="btn btn-sm btn-warning text-dark btn-action"
                                       title="Editar tasca">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form method="POST"
                                          action="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $id ?>/delete"
                                          class="d-inline"
                                          onsubmit="return confirmarEliminacio(<?= $nomJs ?>);">
                                        <button type="submit" class="btn btn-sm btn-danger btn-action" title="Eliminar tasca">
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

<div class="alert alert-info d-flex align-items-center gap-2 mt-3 mb-0 shadow-sm" role="status">
    <i class="bi bi-info-circle-fill"></i>
    <span>
        <strong>Total:</strong> <?= $totalTasques ?> <?= $totalTasques === 1 ? 'tasca registrada' : 'tasques registrades' ?>
    </span>
</div>

<script>
function confirmarEliminacio(nomTasca) {
    return confirm('Estàs segur que vols eliminar la tasca "' + nomTasca + '"?');
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
