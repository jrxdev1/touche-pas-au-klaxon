<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Touche pas au klaxon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/touche_pas_au_klaxon/public/assets/css/main.css">
</head>
<body>
    <?php require __DIR__ . '/partials/header.php'; ?>

<div class="container mt-5">
    <?php if (!isset($_SESSION['user'])): ?>
        <h1 class="title mb-4">Pour obtenir plus d'informations sur un trajet, veuillez vous connecter</h1>
    <?php endif; ?>

    <?php if (isset($_SESSION['user'])): ?>
        <h1 class="title mb-4">Trajets proposés</h1>
    <?php endif; ?>
    
    <?php $trajets = $trajets ?? []; ?>

    <table class="table table-bordered table-striped align-middle">
    
        <thead>
            <tr>
                <th>Départ</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Places</th>
                <?php if (isset($_SESSION['user'])): ?>
                    <th> </th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($trajets as $trajet): ?>

                <tr>
                    <!--Départ-->
                    <td><?=($trajet['depart']) ?></td>
                    
                    <!--Date de départ-->
                    <td><?= date('d/m/Y', strtotime($trajet['date_depart'])) ?></td>

                    <!--heure de départ-->
                    <td><?= date('H:i', strtotime($trajet['date_depart'])) ?></td>

                    <!--Destination-->
                    <td><?= $trajet['arrivee'] ?></td>

                    <!--Date d'arrivée-->
                    <td><?= date('d/m/Y', strtotime($trajet['date_arrivee'])) ?></td>

                    <!--Heure d'arrivée-->
                    <td><?= date('H:i', strtotime($trajet['date_arrivee'])) ?></td>

                    <!--Places-->
                    <td><?= $trajet['places_libres'] ?></td>

                    <!--Actions-->
                    <?php if (isset($_SESSION['user'])): ?>
                    <td class="actions">
                        <!--Bouton détails-->
                        <button class="btn btn-sm blue" data-bs-toggle="modal" data-bs-target="#modal<?= $trajet['id'] ?>">
                            <img src="/touche_pas_au_klaxon/public/assets/img/details.png" alt="Détails">
                        </button>

                        <!--Bouton modifier-->
                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $trajet['conducteur_id']): ?>
                            <a href="/touche_pas_au_klaxon/public/edit-trajet?id=<?= $trajet['id'] ?>" class="btn btn-sm green">
                                <img src="/touche_pas_au_klaxon/public/assets/img/edit.png" alt="Modifier">
                            </a>
                        <?php endif; ?>

                        <!--Bouton supprimer-->
                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['id'] == $trajet['conducteur_id']): ?>

                            <form method="POST" action="/touche_pas_au_klaxon/public/delete-trajet" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $trajet['id'] ?>">
                                <button class="btn btn-sm red">
                                    <img src="/touche_pas_au_klaxon/public/assets/img/delete.png" alt="Supprimer">
                                </button>
                            </form>

                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>

                <!--Fenêtre avec les détails du conducteur-->
                <div class="modal fade" id="modal<?= $trajet['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Détails du trajet</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p><strong>Conducteur :</strong> <?= htmlspecialchars($trajet['prenom']) ?> <?= htmlspecialchars($trajet['nom']) ?></p>

                            <p><strong>Téléphone :</strong> <?= htmlspecialchars($trajet['telephone']) ?></p>

                            <p><strong>Email :</strong> <?= htmlspecialchars($trajet['email']) ?></p>

                            <p><strong>Nombre total de places :</strong> <?= $trajet['places_totales'] ?></p>
                        </div>

                        <div class="modal-footer">
                            <button type="button" data-bs-dismiss="modal">Fermer</button>
                        </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>

    </table>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>