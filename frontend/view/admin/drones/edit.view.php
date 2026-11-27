<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un drone</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Créer un drone</h2>
<form action="edit.php?<?= isset($op) ? "op=$op" : "" ?><?= $op === "m" && isset($id_drone) ? "&id_drone=$id_drone" : "" ?>" method="POST">
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="<?= isset($drone) ? $drone["nom"] : "" ?>"><br>
    <label for="modele">Modèle</label>
    <input type="text" name="modele" id="modele" value="<?= isset($drone) ? $drone["modele"] : "" ?>"><br>
    <label for="description">Description</label>
    <input type="text" name="description" id="description" value="<?= isset($drone) ? $drone["description"] : "" ?>"><br><br>
    <?= isset($msgRetour) ? $msgRetour : "" ?><br>
    <input type="submit" name="submit" value="Valider">
</form>
</body>
</html>