<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un trajet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/touche_pas_au_klaxon/public/assets/css/main.css">
</head>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <div class="container mt-5">
    <h2>Créer un trajet</h2>

    <?php
    $agences = $agences ?? [];
    $user = $user ?? [];
    ?>

    <form method="POST" action="/touche_pas_au_klaxon/public/create-trajet-post">

        <!-- Départ -->
        <div class="mb-3">
            <label>Agence de départ</label>
            <select name="depart" class="form-control" required>
                <?php foreach ($agences as $agence): ?>
                    <option value="<?= $agence['id'] ?>">
                        <?= htmlspecialchars($agence['nom_ville']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Arrivée -->
        <div class="mb-3">
            <label>Agence d’arrivée</label>
            <select name="arrivee" class="form-control" required>
                <?php foreach ($agences as $agence): ?>
                    <option value="<?= $agence['id'] ?>">
                        <?= htmlspecialchars($agence['nom_ville']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Dates -->
        <div class="mb-3">
            <label>Date et heure de départ</label>
            <input type="datetime-local" name="date_depart" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Date et heure d'arrivée</label>
            <input type="datetime-local" name="date_arrivee" class="form-control" required>
        </div>

        <!-- Places -->
        <div class="mb-3">
            <label>Nombre de places disponibles</label>
            <input type="number" name="places" class="form-control" required>
        </div>

        <!-- Informations non modifiables sur le conducteur -->
        <div>
            <h3>Conducteur</h3>
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>" disabled>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>

            <div class="mb-3">
                <label>Téléphone</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['telephone']) ?>" disabled>
            </div>
        </div>
        <button class="btn create-btn">Créer</button>
    </form>
</div>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>



