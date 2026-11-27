<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Admin</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Liste des utilisateurs</h2><br><br>
<div>
    <?php foreach($users as $user): ?>
        <p>- <?= $user["nom"] ?> <?= $user["prenom"] ?> | <?= $user["email"] ?> | <?= $user["code_role"] === "admin" ? "Administrateur" : "Opérateur" ?><a href="edit.php?op=m&id_utilisateur=<?= $user["id_utilisateur"] ?>">Modifier</a> <a href="delete.php?id_utilisateur=<?= $user["id_utilisateur"] ?>">Supprimer</a></p>
    <?php endforeach; ?>
    <br>
    <a href="edit.php?op=a">Créer un opérateur</a><br>
    <a href="../index.php">Retour</a>
</div>
</body>
</html>