<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un utilisateur</title>
</head>
<body>
<h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>
<h2>Créer un utilisateur</h2>
<form action="edit.php?<?= isset($op) ? "op=$op" : "" ?><?= $op === "m" && isset($id_user) ? "&id_utilisateur=$id_user" : "" ?>" method="POST">
    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="<?= isset($user) ? $user["nom"] : "" ?>"><br>
    <label for="prenom">Prénom</label>
    <input type="text" name="prenom" id="prenom" value="<?= isset($user) ? $user["prenom"] : "" ?>"><br>
    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= isset($user) ? $user["email"] : "" ?>"><br>
    <label for="login">Login</label>
    <input type="text" name="login" id="login" value="<?= isset($user) ? $user["login"] : "" ?>"><br>
    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password"    ><br><br>
    <?= isset($msgRetour) ? $msgRetour : "" ?><br>
    <input type="submit" name="submit" value="Valider">
</form>
</body>
</html>