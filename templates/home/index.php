<?php
ob_start();
$isLoggedIn = isLoggedIn();
$currentUserId = $isLoggedIn ? \Helpers\Session::get('user_id') : null;
?>

<h1 class="mb-4">Trajets proposés</h1>

<?php if (!$isLoggedIn): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        Pour obtenir plus d'informations sur un trajet, veuillez vous connecter
    </div>
<?php endif; ?>

<?php if (empty($trajets)): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        Aucun trajet disponible pour le moment
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Départ</th>
                    <th>Date</th>
                    <th>Destination</th>
                    <th>Date</th>
                    <th>Places</th>
                    <?php if ($isLoggedIn): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trajets as $trajet): ?>
                    <tr>
                        <td><?= e($trajet['ville_depart']) ?></td>
                        <td><?= formatDate($trajet['date_heure_depart']) ?></td>
                        <td><?= e($trajet['ville_arrivee']) ?></td>
                        <td><?= formatDate($trajet['date_heure_arrivee']) ?></td>
                        <td><?= e($trajet['nb_places_disponibles']) ?></td>

                        <?php if ($isLoggedIn): ?>
                            <td>
                                <!-- Bouton voir détails (modale) -->
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal-<?= $trajet['id_trajet'] ?>" title="Voir les détails">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <!-- Si l'utilisateur est l'auteur du trajet -->
                                <?php if ($trajet['id_utilisateur_auteur'] == $currentUserId): ?>
                                    <a href="<?= BASE_URL ?>/trajets/<?= $trajet['id_trajet'] ?>/edit" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST" action="<?= BASE_URL ?>/trajets/<?= $trajet['id_trajet'] ?>/delete" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce trajet ?');">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>

                    <?php if ($isLoggedIn): ?>
                        <!-- Modale pour afficher les détails -->
                        <div class="modal fade" id="modal-<?= $trajet['id_trajet'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Détails du trajet</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p><strong>Auteur :</strong> <?= e($trajet['prenom']) ?> <?= e($trajet['nom']) ?></p>
                                        <p><strong>Téléphone :</strong> <?= e($trajet['telephone']) ?></p>
                                        <p><strong>Email :</strong> <?= e($trajet['email']) ?></p>
                                        <p><strong>Nombre total de places :</strong> <?= e($trajet['nb_places_total']) ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>