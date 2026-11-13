<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>
    <h1>Bienvenue <?= $user->getNom() . " " . $user->getPrenom() ?></h1>
    <p>Login : <?= $user->getLogin() ?></p>
    <p>Password : <?= $user->getPassword() ?></p>

    <a href="./signout.php">Déconnexion</a>
</body>
</html>