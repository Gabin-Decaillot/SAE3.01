<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Admin</title>
</head>
<body>
    <h1><?= $user->getNom() . " " . $user->getPrenom() ?>, connecté en tant qu'administrateur</h1>

    <p>Cette page est la page d'accueil de l'admin, elle lui permet de naviguer entre les CRUD</p>

    <a href="./users/index.php">Utilisateur</a><br>
    <a href="./drones/index.php">Drones</a><br>
    <a href="./missions/index.php">Missions</a><br>
    <br><br> 

    
    <a href="../auth/logout.php">Déconnexion</a>
</body>
</html>