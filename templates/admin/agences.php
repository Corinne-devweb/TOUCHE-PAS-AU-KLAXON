<?php ob_start(); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Gestion des agences</h1>
    <a href="<?= BASE_URL ?>/admin/agences/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Créer une agence
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom de la ville</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agences as $agence): ?>
                        <tr>
                            <td><?= e($agence['id_agence']) ?></td>
                            <td><?= e($agence['nom_ville']) ?></td>
                            <td><?= formatDateTime($agence['created_at']) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/agences/<?= $agence['id_agence'] ?>/edit" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Modifier
                                </a>

                                <form method="POST" action="<?= BASE_URL ?>/admin/agences/<?= $agence['id_agence'] ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette agence ?');">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-secondary">Retour au tableau de bord</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>