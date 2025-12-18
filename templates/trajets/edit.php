<?php ob_start(); ?>

<h1 class="mb-4">Modifier un trajet</h1>

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/trajets/<?= $trajet['id_trajet'] ?>/update">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="id_agence_depart" class="form-label">Agence de départ *</label>
                    <select class="form-select" id="id_agence_depart" name="id_agence_depart" required>
                        <option value="">Sélectionnez une ville</option>
                        <?php foreach ($agences as $agence): ?>
                            <option value="<?= $agence['id_agence'] ?>" <?= $agence['id_agence'] == $trajet['id_agence_depart'] ? 'selected' : '' ?>>
                                <?= e($agence['nom_ville']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="id_agence_arrivee" class="form-label">Agence d'arrivée *</label>
                    <select class="form-select" id="id_agence_arrivee" name="id_agence_arrivee" required>
                        <option value="">Sélectionnez une ville</option>
                        <?php foreach ($agences as $agence): ?>
                            <option value="<?= $agence['id_agence'] ?>" <?= $agence['id_agence'] == $trajet['id_agence_arrivee'] ? 'selected' : '' ?>>
                                <?= e($agence['nom_ville']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_depart" class="form-label">Date de départ *</label>
                    <input type="date" class="form-control" id="date_depart" name="date_depart"
                        value="<?= date('Y-m-d', strtotime($trajet['date_heure_depart'])) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="heure_depart" class="form-label">Heure de départ *</label>
                    <input type="time" class="form-control" id="heure_depart" name="heure_depart"
                        value="<?= date('H:i', strtotime($trajet['date_heure_depart'])) ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="date_arrivee" class="form-label">Date d'arrivée *</label>
                    <input type="date" class="form-control" id="date_arrivee" name="date_arrivee"
                        value="<?= date('Y-m-d', strtotime($trajet['date_heure_arrivee'])) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="heure_arrivee" class="form-label">Heure d'arrivée *</label>
                    <input type="time" class="form-control" id="heure_arrivee" name="heure_arrivee"
                        value="<?= date('H:i', strtotime($trajet['date_heure_arrivee'])) ?>" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="nb_places_total" class="form-label">Nombre total de places *</label>
                    <input type="number" class="form-control" id="nb_places_total" name="nb_places_total"
                        min="1" max="8" value="<?= e($trajet['nb_places_total']) ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="nb_places_disponibles" class="form-label">Places disponibles *</label>
                    <input type="number" class="form-control" id="nb_places_disponibles" name="nb_places_disponibles"
                        min="0" max="<?= e($trajet['nb_places_total']) ?>" value="<?= e($trajet['nb_places_disponibles']) ?>" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-warning">Modifier le trajet</button>
                <a href="<?= BASE_URL ?>/" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>