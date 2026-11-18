<?php


define("ACCESS_LEVEL", "public");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$identifiants = [
    "login" => (isset($_POST["login"]) && strlen($_POST["login"] > 0)) ? $_POST["login"] : "",
    "password" => (isset($_POST["password"]) && strlen($_POST["password"] > 0)) ? $_POST["password"] : "",
];

if (strlen($identifiants["login"]) == 0 && strlen($identifiants["password"]) == 0) {
    $msgRetour = "";
}
else {
    try {
        $data = HttpClient::post("/auth/login", $identifiants);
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

require_once("../../view/auth/login.view.php");