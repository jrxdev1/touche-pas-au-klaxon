# Touche pas au klaxon

Ce site web est un projet qui propose une application web de **gestion des trajets entre les agences** d'une entreprise.

Projet réalisé avec un backend PHP qui interroge une base de donnée MySQL et un frontend PHP.

## Fonctionnalités

### Utilisateur :
- Connexion sécurisée à son compte
- Création de trajets
- Modification et suppression de ses trajets
- Consultation des trajets disponibles
- Consultation des détails d'un trajet et de son conducteur via une fenêtre modale Bootstrap

### Admin :
- Connexion sécurisée à son compte admin
- Gère les utilisateurs
- A accès à la liste des agences et peut en créer, les modifier ou les supprimer
- Voit la liste des trajets et peut les supprimer

## Architecture en MVC
- `app/Models` → accès base de données
- `app/Controllers` → logique métier
- `app/Views` → affichage
- `config/Database.php` → connexion PDO
- `public/index.php` → routeur

## Base de données
- `users`
- `agences`
- `trajets`

Relations :
- un trajet appartient à un utilisateur
- un trajet a une agence de départ et d’arrivée

## Sécurité
- Mots de passe hashés (`password_hash`)
- Vérification avec `password_verify`
- Protection des routes admin
- Vérification des droits utilisateurs
- Aucun détail du trajet (nom du conducteur, n°de téléphone, mail) visible hors authentification.

## Lancer le projet

### Avant de commencer, assurez-vous d’avoir installé :
- [XAMPP](https://www.apachefriends.org/fr/index.html) (pour MySQL)

### Guide d'installation :

1. Placer le dossier du projet dans `xampp/htdocs`
2. Lancer **Apache** + **MySQL** (XAMPP)
3. Importer `schema.sql` puis `data.sql` dans [phpmyadmin](http://localhost/phpmyadmin/)
4. Accéder à : http://localhost/touche_pas_au_klaxon/public/


## Technologies utilisées
- [Bootstrap](https://getbootstrap.com/)
- [Sass](https://sass-lang.com/)
- [PHPUnit](https://phpunit.de/) pour les tests
- [PHPStan](https://phpstan.org/) pour l'analyse des bugs dans le code


## Tests

### Lancer les tests avec PHPUnit :

```bash
vendor/bin/phpunit tests
```

### Analyser le code avec PHPStan :

```bash
vendor/bin/phpstan analyse app --level=3
```
