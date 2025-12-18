<?php ob_start(); ?>

<h1 class="mb-4">Gestion de tous les trajets</h1>

<div class="card shadow">
    <div class="card-body">
        <?php if (empty($trajets)): ?>
            <div class="alert alert-info">Aucun trajet enregistré</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Départ</th>
                            <th>Arrivée</th>
                            <th>Date départ</th>
                            <th>Places</th>
                            <th>Auteur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trajets as $trajet): ?>
                            <tr>
                                <td><?= e($trajet['id_trajet']) ?></td>
                                <td><?= e($trajet['ville_depart']) ?></td>
                                <td><?= e($trajet['ville_arrivee']) ?></td>
                                <td><?= formatDateTime($trajet['date_heure_depart']) ?></td>
                                <td><?= e($trajet['nb_places_disponibles']) ?> / <?= e($trajet['nb_places_total']) ?></td>
                                <td><?= e($trajet['prenom']) ?> <?= e($trajet['nom']) ?></td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/admin/trajets/<?= $trajet['id_trajet'] ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?');">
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
        <?php endif; ?>
    </div>
</div>

<div class="mt-3">
    <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-secondary">Retour au tableau de bord</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>