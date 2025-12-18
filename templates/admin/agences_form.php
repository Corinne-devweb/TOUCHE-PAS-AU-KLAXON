<?php ob_start(); ?>

<h1 class="mb-4"><?= $agence ? 'Modifier' : 'Créer' ?> une agence</h1>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="<?= $agence ? BASE_URL . '/admin/agences/' . $agence['id_agence'] . '/update' : BASE_URL . '/admin/agences/store' ?>">

                    <div class="mb-3">
                        <label for="nom_ville" class="form-label">Nom de la ville *</label>
                        <input type="text" class="form-control" id="nom_ville" name="nom_ville"
                            value="<?= $agence ? e($agence['nom_ville']) : '' ?>" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?= $agence ? 'Modifier' : 'Créer' ?> l'agence
                        </button>
                        <a href="<?= BASE_URL ?>/admin/agences" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>