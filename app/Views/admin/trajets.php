<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/touche_pas_au_klaxon/public/assets/css/main.css">
</head>
<body>
    <?php require __DIR__ . '/../partials/header.php'; ?>

<div class="container mt-5">

    <h2>Trajets</h2>
    <table class="table">
        <tr>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        
        <?php $trajets = $trajets ?? []; ?>
        <?php foreach ($trajets as $t): ?>
            <tr>
                <td><?= $t['depart'] ?></td>
                <td><?= $t['arrivee'] ?></td>
                <td><?= $t['date_depart'] ?></td>

                <td class="actions">
                    <form method="POST" action="/touche_pas_au_klaxon/public/delete-trajet">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button class="btn btn-sm red">
                            <img src="/touche_pas_au_klaxon/public/assets/img/delete.png" alt="Supprimer">
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


