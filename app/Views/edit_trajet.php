<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un trajet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/touche_pas_au_klaxon/public/assets/css/main.css">
</head>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

    <div class="container mt-5">
    <h2>Modifier un trajet</h2>
    <?php
    $trajet = $trajet ?? [];
    $agences = $agences ?? [];
    ?>
    
    <form method="POST" action="/touche_pas_au_klaxon/public/update-trajet">

        <input type="hidden" name="id" value="<?= $trajet['id'] ?>">

        <!-- Départ -->
        <div class="mb-3">
        <label for="">Agence de départ</label>
        <select name="depart" class="form-control" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id'] ?>"
                    <?= $agence['id'] == $trajet['depart_agence_id'] ? 'selected' : '' ?>>
                    <?= $agence['nom_ville'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        </div>

        <!-- Arrivée -->
        <div class="mb-3">
        <label for="">Agence d'arrivée</label>
        <select name="arrivee" class="form-control" required>
            <?php foreach ($agences as $agence): ?>
                <option value="<?= $agence['id'] ?>"
                    <?= $agence['id'] == $trajet['arrivee_agence_id'] ? 'selected' : '' ?>>
                    <?= $agence['nom_ville'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        </div>

        <!--Date de départ-->
        <div class="mb-3">
            <label for="">Date et heure de départ</label>
            <input type="datetime-local" name="date_depart" class="form-control"
                value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_depart'])) ?>">
        </div>

        <!--Date de d'arrivée-->
        <div class="mb-3">
            <label for="">Date et heure d'arrivée</label>
            <input type="datetime-local" name="date_arrivee" class="form-control"
                value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_arrivee'])) ?>">
        </div>

        <!--Places disponibles-->
        <div class="mb-3">
            <label for="">Nombre de places disponibles</label>
            <input type="number" name="places" class="form-control" value="<?= $trajet['places_totales'] ?>">
        </div>

        <button class="btn create-btn">Modifier</button>

    </form>
    </div>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>
</html>

