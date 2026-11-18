<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Opérateur</title>
</head>
<body>
    <h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'opérateur</h1>

    <p>Cette page est la page d'accueil de l'opérateur.</p>

    <a href="../auth/logout.php">Déconnexion</a>
</body>
</html>