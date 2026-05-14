<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$uri = $_SERVER['REQUEST_URI'];

require_once '../app/Controllers/HomeController.php';
require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/TrajetController.php';
require_once '../app/Controllers/AdminController.php';

/**
 * Gère le routage des requetes vers les bons controleurs.
 */

if ($uri === '/touche_pas_au_klaxon/public/' || $uri === '/touche_pas_au_klaxon/public') {
    $controller = new HomeController();
    $controller->index();
}

elseif ($uri === '/touche_pas_au_klaxon/public/login') {
    $controller = new AuthController();
    $controller->loginForm();
}

elseif ($uri === '/touche_pas_au_klaxon/public/login-post' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AuthController();
    $controller->login();
}

elseif ($uri === '/touche_pas_au_klaxon/public/logout') {
    $controller = new AuthController();
    $controller->logout();
}

elseif ($uri === '/touche_pas_au_klaxon/public/create-trajet') {
    $controller = new TrajetController();
    $controller->createForm();
}

elseif ($uri === '/touche_pas_au_klaxon/public/create-trajet-post' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new TrajetController();
    $controller->store();
}

elseif ($uri === '/touche_pas_au_klaxon/public/delete-trajet' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new TrajetController();
    $controller->delete();
}

elseif (str_starts_with($uri,'/touche_pas_au_klaxon/public/edit-trajet')) {
    $controller = new TrajetController();
    $controller->editForm();
}

elseif ($uri === '/touche_pas_au_klaxon/public/update-trajet' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new TrajetController();
    $controller->update();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/users') {
    $controller = new AdminController();
    $controller->users();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/agences') {
    $controller = new AdminController();
    $controller->agences();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/trajets') {
    $controller = new AdminController();
    $controller->trajets();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/agence-create') {
    $controller = new AdminController();
    $controller->createAgenceForm();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/agence-store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AdminController();
    $controller->storeAgence();
}

elseif (str_starts_with($uri,'/touche_pas_au_klaxon/public/admin/agence-edit')) {
    $controller = new AdminController();
    $controller->editAgenceForm();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/agence-update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AdminController();
    $controller->updateAgence();
}

elseif ($uri === '/touche_pas_au_klaxon/public/admin/agence-delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new AdminController();
    $controller->deleteAgence();
}

?>