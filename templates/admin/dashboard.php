<?php ob_start(); ?>

<h1 class="mb-4">Tableau de bord administrateur</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users"></i> Utilisateurs</h5>
                <p class="card-text display-4"><?= $stats['nb_utilisateurs'] ?></p>
                <a href="<?= BASE_URL ?>/admin/utilisateurs" class="btn btn-light">Voir la liste</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-building"></i> Agences</h5>
                <p class="card-text display-4"><?= $stats['nb_agences'] ?></p>
                <a href="<?= BASE_URL ?>/admin/agences" class="btn btn-light">Voir la liste</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-info mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-car"></i> Trajets disponibles</h5>
                <p class="card-text display-4"><?= $stats['nb_trajets_disponibles'] ?></p>
                <a href="<?= BASE_URL ?>/admin/trajets" class="btn btn-light">Voir la liste</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mt-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Accès rapide</h5>
    </div>
    <div class="card-body">
        <div class="list-group">
            <a href="<?= BASE_URL ?>/admin/agences/create" class="list-group-item list-group-item-action">
                <i class="fas fa-plus"></i> Créer une nouvelle agence
            </a>
            <a href="<?= BASE_URL ?>/admin/trajets" class="list-group-item list-group-item-action">
                <i class="fas fa-list"></i> Gérer tous les trajets
            </a>
            <a href="<?= BASE_URL ?>/" class="list-group-item list-group-item-action">
                <i class="fas fa-home"></i> Retour à la page d'accueil
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/default.php';
?>