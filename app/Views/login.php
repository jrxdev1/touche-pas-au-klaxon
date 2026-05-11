<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css?v=<?= time() ?>" rel="stylesheet">
    <link rel="stylesheet" href="/touche_pas_au_klaxon/public/assets/css/main.css">
</head>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

<div class="container mt-5">

    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form class="login" method="POST" action="/touche_pas_au_klaxon/public/login-post">

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn">Se connecter</button>
    </form>

</div>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>