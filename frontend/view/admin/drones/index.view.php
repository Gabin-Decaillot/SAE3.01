<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drones Admin</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Liste des drones</h2><br><br>
<div>
    <?php foreach($drones as $drone): ?>
        <p>- <?= $drone["nom"] ?> | <?= $drone["modele"] ?> | <?= $drone["description"] ?> <a href="edit.php?op=m&id_drone=<?= $drone["id_drone"] ?>">Modifier</a> <a href="delete.php?id_drone=<?= $drone["id_drone"] ?>">Supprimer</a></p>
    <?php endforeach; ?>
    <br>
    <a href="edit.php?op=a">Créer un drone</a><br>
    <a href="../index.php">Retour</a>
</div>
</body>
</html>