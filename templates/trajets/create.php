<?php ob_start(); ?>

<h1 class="mb-4">Créer un trajet</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/trajets/store">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="id_agence_depart" class="form-label">Agence de départ *</label>
                            <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
                                <option value="">Sélectionnez une ville</option>
                                <?php foreach ($agences as $agence): ?>
                                    <option value="<?= $agence['id_agence'] ?>"><?= e($agence['nom_ville']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="id_agence_arrivee" class="form-label">Agence d'arrivée *</label>
                            <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
                                <option value="">Sélectionnez une ville</option>
                                <?php foreach ($agences as $agence): ?>
                                    <option value="<?= $agence['id_agence'] ?>"><?= e($agence['nom_ville']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date_depart" class="form-label">Date de départ *</label>
                            <input type="date" class="form-control" id="date_depart" name="date_depart" required min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="heure_depart" class="form-label">Heure de départ *</label>
                            <input type="time" class="form-control" id="heure_depart" name="heure_depart" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                            <input type="date" class="form-control" id="date_arrivee" name="date_arrivee" required min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="heure_arrivee" class="form-label">Heure d'arrivée *</label>
                            <input type="time" class="form-control" id="heure_arrivee" name="heure_arrivee" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nb_places_total" class="form-label">Nombre de places disponibles *</label>
                        <input type="number" class="form-control" id="nb_places_total" name="nb_places_total" min="1" max="8" required>
                        <small class="text-muted">Maximum 8 places</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Créer le trajet</button>
                        <a href="<?= BASE_URL ?>/" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Vos informations</h5>
            </div>
            <div class="card-body">
                <p><strong>Nom :</strong> <?= e($user['nom']) ?></p>
                <p><strong>Prénom :</strong> <?= e($user['prenom']) ?></p>
                <p><strong>Email :</strong> <?= e($user['email']) ?></p>
                <p><strong>Téléphone :</strong> <?= e($user['telephone']) ?></p>
                <small class="text-muted">Ces informations seront visibles par les autres utilisateurs connectés.</small>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>