<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une mission</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Créer une mission</h2>
<form action="edit.php?<?= isset($op) ? "op=$op" : "" ?><?= $op === "m" && isset($id_mission) ? "&id_mission=$id_mission" : "" ?>" method="POST">
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="<?= isset($mission) ? $mission["nom"] : "" ?>"><br>
    <label for="description">Description</label>
    <input type="text" name="description" id="description" value="<?= isset($mission) ? $mission["description"] : "" ?>"><br>
    <label for="date_prevue">Date prévue</label>
    <input type="datetime-local" name="date_prevue" id="date_prevue" value="<?= isset($mission) ? $mission["date_prevue"] : "" ?>"><br>
    <label for="id_drone">Drone</label>
    <select list="drones" name="id_drone" id="id_drone" value="<?= isset($mission) ? $mission["id_drone"] : "" ?>">
        <?= $opt_drones ?>
    </select><br>
    <label for="id_utilisateur">Utilisateur</label>
    <select list="users" name="id_utilisateur" id="id_utilisateur" value="<?= isset($mission) ? $mission["id_utilisateur"] : "" ?>">
        <?= $opt_users ?>
    </select><br>
    <label for="code_statut">Status</label>
    <select name="code_statut" id="code_statut" value="<?= isset($mission) ? $mission["code_statut"] : "" ?>">
        <?= $opt_statut ?>
    </select><br>
    <?= isset($msgRetour) ? $msgRetour : "" ?><br>
    <input type="submit" name="submit" value="Valider">
</form>
</body>
</html>