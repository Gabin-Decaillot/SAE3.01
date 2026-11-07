<?php

require_once(__DIR__ . "/src/loader/load-env.php");
$dotenv = new DotEnv();
$dotenv->load(__DIR__ . "/.env");

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>
    <h1>COUCOU</h1>

    <h2>Data du .ENV</h2>
    <p>SBGD = <?= $_ENV["DB_SGBD"] ?></p>
    <p>NAME = <?= $_ENV["DB_NAME"] ?></p>
    <p>USER = <?= $_ENV["DB_USER"] ?></p>
    <p>PASS = <?= $_ENV["DB_PASS"] ?></p>
</body>
</html>