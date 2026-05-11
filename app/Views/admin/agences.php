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

    <h2>Agences</h2>
    <table class="table">
        <?php $agences = $agences ?? []; ?>
        <?php foreach ($agences as $a): ?>
            <tr>
                <td><?= $a['nom_ville'] ?></td>
                <td class="actions">
                    <a href="/touche_pas_au_klaxon/public/admin/agence-edit?id=<?= $a['id'] ?>" class="btn btn-sm green">
                        <img src="/touche_pas_au_klaxon/public/assets/img/edit.png" alt="Modifier">
                    </a>
                    <form method="POST" action="/touche_pas_au_klaxon/public/admin/agence-delete" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-sm red">
                            <img src="/touche_pas_au_klaxon/public/assets/img/delete.png" alt="Supprimer">
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="/touche_pas_au_klaxon/public/admin/agence-create" class="btn mb-2 create-btn">Ajouter une agence</a>
</div>
    <?php require __DIR__ . '/../partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


