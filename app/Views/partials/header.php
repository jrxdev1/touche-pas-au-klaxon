<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;

?>

<nav class="navbar navbar-expand-lg px-3">

    <a href="/touche_pas_au_klaxon/public/">
        Touche pas au klaxon
    </a>

    <div class="ms-auto d-flex align-items-center gap-3">

        <?php if ($user && $user['role'] === 'admin'): ?>
            <a href="/touche_pas_au_klaxon/public/admin/users" class="btn btn-sm">
                Utilisateurs
            </a>

            <a href="/touche_pas_au_klaxon/public/admin/agences" class="btn btn-sm">
                Agences
            </a>

            <a href="/touche_pas_au_klaxon/public/admin/trajets" class="btn btn-sm">
                Trajets
            </a>
        <?php endif; ?>
        <?php if (is_array($user)): ?>
        
            <?php if ($user && $user['role'] === 'user'): ?>
                <a href="/touche_pas_au_klaxon/public/create-trajet" class="btn btn-sm">
                Créer un trajet
                </a>
            <?php endif; ?>
            
            <span>
                Bonjour <?= htmlspecialchars($user['prenom']) ?> <?= htmlspecialchars($user['nom']) ?>
            </span>

            <a href="/touche_pas_au_klaxon/public/logout" class="btn btn-sm">
                Déconnexion
            </a>

        <?php else: ?>

            <a href="/touche_pas_au_klaxon/public/login" class="btn btn-sm">
                Connexion
            </a>

        <?php endif; ?>

    </div>
</nav>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success">
            <?= $_SESSION['flash'] ?>
        </div>
    </div>

    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

