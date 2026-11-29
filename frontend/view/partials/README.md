# Partials des vues

Ce dossier contient les morceaux de page partagés par toutes les vues connectées (espace admin et espace opérateur). Ils évitent de recopier dans chaque vue le `<head>`, le menu latéral et la fermeture de la page.

| Fichier | Rôle |
| :-- | :-- |
| `top.php` | Ouvre la page : `<head>` (polices, CSS Tailwind), menu latéral, balise `<main>` |
| `bottom.php` | Ferme `</main>`, `</body>` et `</html>` |
| `helpers.php` | Fonctions utilitaires (voir plus bas) |
| `choix_mission.php` | Sélecteur de mission des pages « Dernières mesures » et « Graphique » |

## Utiliser le gabarit dans une vue

```php
<?php
$titre = "Drones";       // titre de l'onglet : « Vol-Tige · Drones »
$actif = "drones";       // entrée du menu à surligner
require(PATH . "/view/partials/top.php");
?>

<h1>Mon contenu</h1>

<?php require(PATH . "/view/partials/bottom.php"); ?>
```

Le contenu de la page se place entre les deux `require`.

### Variables attendues par `top.php`

| Variable | Origine | Description |
| :-- | :-- | :-- |
| `$user` | `controller/init.php` | Utilisateur connecté (objet `Utilisateur`). Sert au menu et au bloc profil. |
| `$titre` | la vue | Titre de la page. |
| `$actif` | la vue | Clé de l'entrée de menu active : `users`, `drones`, `missions` (admin) ou `missions`, `mesures`, `graphique` (opérateur). Vide : aucune entrée active. |

Le menu affiché dépend de `$user->getRole()` : administrateur (Utilisateurs, Drones, Missions) ou opérateur (Missions, Dernières mesures, Graphique). Le logo mène à l'accueil du rôle (`/controller/admin/index.php` ou `/controller/op/index.php`).

Les liens et le CSS passent par la constante `URL` définie dans `config/config.php`, et les `require` par `PATH`.

## `helpers.php`

```php
require_once(PATH . "/view/partials/helpers.php");
```

| Fonction | Rôle |
| :-- | :-- |
| `h($s)` | Raccourci de `htmlspecialchars` : à utiliser pour tout texte venant de l'API ou de l'utilisateur |
| `formatDate($d)` | `2026-11-19 10:00:00` devient `19/11/26 10:00` (« — » si vide) |
| `formatNombre($v, $dec = 2)` | Nombre au format français sans zéros inutiles : `1007.90` devient `1007,9` |
| `classeStatut($statut)` | Classes Tailwind du badge d'une mission (Prévue, En cours, Terminée, Annulée) |

## `choix_mission.php`

Formulaire GET avec une liste déroulante qui se soumet au changement. Variables attendues : `$missions` (liste renvoyée par `GET /missions/`) et `$id_mission` (mission sélectionnée). Il se place dans le `<header>` de la page :

```php
<?php require(PATH . "/view/partials/choix_mission.php"); ?>
```

## Pages qui n'utilisent pas ces partials

La page de connexion (`view/auth/login.view.php`) n'a pas de menu : elle a son propre `<head>` complet.

## Ajouter une entrée de menu

1. Ouvrir `top.php`.
2. Ajouter une ligne `$lien("<clé>", URL . "/controller/...", "Libellé")` dans le bloc admin ou opérateur.
3. Dans la vue concernée, mettre `$actif = "<clé>";`.

## Tailwind

Les classes sont lues dans `view/` (`@source "../view"` dans `src/input.css`), donc ces partials sont pris en compte. Après avoir ajouté de nouvelles classes, relancer `npm run build` (ou laisser `npm run dev` tourner).
