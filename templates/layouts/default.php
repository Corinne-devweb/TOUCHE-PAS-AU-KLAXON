<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? APP_NAME ?> - <?= APP_NAME ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS personnalisé -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/header.php'; ?>

    <main class="container my-4">
        <?php
        // Afficher les messages flash
        if (\Helpers\Flash::has()) {
            echo \Helpers\Flash::display();
        }
        ?>

        <?php
        // Contenu de la page injecté par les vues
        echo $content ?? '';
        ?>
    </main>

    <?php include __DIR__ . '/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS personnalisé -->
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>

</html>