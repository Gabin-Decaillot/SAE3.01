<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <h1>Bienvenue <?= $user->getNom() . " " . $user->getPrenom() ?></h1>
    <p>Login : <?= $user->getLogin() ?></p>
    <p>Password : <?= $user->getPassword() ?></p>

    <a href="./logout.php">Déconnexion</a>
</body>
</html>