<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Missions Admin</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Liste des missions</h2><br><br>
<div>
    <?php foreach($missions as $mission): ?>
        <p>- <?= $mission["nom"] ?> | <?= $mission["description"] ?> | <?= $mission["date_prevue"] ?> | <?= $mission["nom_drone"] ?> | <?= $mission["nom_utilisateur"] ?> | <?= $mission["code_statut"] ?><a href="edit.php?op=m&id_mission=<?= $mission["id_mission"] ?>">Modifier</a> <a href="delete.php?id_mission=<?= $mission["id_mission"] ?>">Supprimer</a></p>
    <?php endforeach; ?>
    <br>
    <a href="edit.php?op=a">Créer une mission</a><br>
    <a href="../index.php">Retour</a>
</div>
</body>
</html>