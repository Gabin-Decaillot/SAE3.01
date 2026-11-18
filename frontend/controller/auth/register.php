<?php

define("ACCESS_LEVEL", "public");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$inputs = [
    "nom" => (isset($_POST["nom"]) && strlen($_POST["nom"] > 0)) ? $_POST["nom"] : "",
    "prenom" => (isset($_POST["prenom"]) && strlen($_POST["prenom"] > 0)) ? $_POST["prenom"] : "",
    "email" => (isset($_POST["email"]) && strlen($_POST["email"] > 0)) ? $_POST["email"] : "",
    "login" => (isset($_POST["login"]) && strlen($_POST["login"] > 0)) ? $_POST["login"] : "",
    "password" => (isset($_POST["password"]) && strlen($_POST["password"] > 0)) ? $_POST["password"] : "",
    "password_verify" => (isset($_POST["password_verify"]) && strlen($_POST["password_verify"] > 0)) ? $_POST["password_verify"] : "",
];

if (isset($_POST["submit"])) {
    try {
        $data = HttpClient::post("/auth/register", $inputs);
        $userData = $data["utilisateur"];

        $user = new Utilisateur(
            $userData["id_utilisateur"],
            $userData["nom"],
            $userData["prenom"],
            $userData["email"],
            $userData["login"],
            $userData["password_hash"],
            Role::tryFrom($userData["code_role"]),
            $userData["actif"],
        );

        session_regenerate_id(true);
        $_SESSION["user"] = $user;
        $_SESSION["token"] = $data["token"];
        $_SESSION["isLoggedIn"] = true;

        header("location: ../" . $user->getRole()->toString() . "/index.php");
        exit();
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once(__DIR__ . "/../../view/auth/register.view.php");