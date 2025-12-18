<?php
$user = currentUser();
$isLoggedIn = isLoggedIn();
$isAdmin = isAdmin();
?>

<header class="bg-dark text-white">
    <nav class="navbar navbar-dark bg-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>/">
                <?= APP_NAME ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($isAdmin): ?>
                        <!-- Menu administrateur -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/utilisateurs">Utilisateurs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/agences">Agences</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/admin/trajets">Trajets</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">Bonjour <?= e($user['prenom']) ?> <?= e($user['nom']) ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout">Déconnexion</a>
                        </li>

                    <?php elseif ($isLoggedIn): ?>
                        <!-- Menu utilisateur connecté -->
                        <li class="nav-item">
                            <a class="btn btn-primary me-2" href="<?= BASE_URL ?>/trajets/create">Créer un trajet</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">Bonjour <?= e($user['prenom']) ?> <?= e($user['nom']) ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout">Déconnexion</a>
                        </li>

                    <?php else: ?>
                        <!-- Menu utilisateur non connecté -->
                        <li class="nav-item">
                            <a class="btn btn-outline-light" href="<?= BASE_URL ?>/login">Connexion</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>