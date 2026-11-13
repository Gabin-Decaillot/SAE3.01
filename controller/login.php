<?php

require_once(__DIR__ . "/../model/utilisateur.class.php");
require_once(__DIR__ . "/../enum/role.php");

session_start();

if (isset($_SESSION["isLoggedIn"])) {
    header("location: ./main.php");
    exit();
}

require_once(__DIR__ . "/../dao/utilisateurDAO.php");
require_once(__DIR__ . "/../auth/auth.php");

$identifiants = [
    "login" => (isset($_POST["login"]) && strlen($_POST["login"] > 0)) ? $_POST["login"] : "",
    "password" => (isset($_POST["password"]) && strlen($_POST["password"] > 0)) ? $_POST["password"] : "",
];

if (strlen($identifiants["login"]) == 0 && strlen($identifiants["password"]) == 0) {
    $msgRetour = "";
}
else {
    $user = UtilisateurDAO::tryLogin($identifiants["login"], $identifiants["password"]);

    if ($user) {
        session_regenerate_id(true);
        $_SESSION["user"] = $user;
        $_SESSION["isLoggedIn"] = true;

        header("location: ./main.php");
        exit();
    }
    else {
        $msgRetour = "<p>Identifiants incorrects</p>";
    }
}

require_once("../view/login.view.php");