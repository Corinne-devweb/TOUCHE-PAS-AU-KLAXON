<?php ob_start(); ?>

<h1 class="mb-4">Gestion des utilisateurs</h1>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Rôle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td><?= e($user['id_utilisateur']) ?></td>
                            <td><?= e($user['nom']) ?></td>
                            <td><?= e($user['prenom']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><?= e($user['telephone']) ?></td>
                            <td>
                                <?php if ($user['role'] === 'administrateur'): ?>
                                    <span class="badge bg-danger">Administrateur</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Utilisateur</span>
                                <?php endif; ?>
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