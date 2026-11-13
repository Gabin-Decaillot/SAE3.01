<?php

require_once(__DIR__ . "/../model/utilisateur.class.php");
require_once(__DIR__ . "/../enum/role.php");

session_start();
if (isset($_SESSION["isLoggedIn"])) {
    header("location: main.php");
}

require_once(__DIR__ . "/../dao/utilisateurDAO.php");
require_once(__DIR__ . "/../auth/auth.php");

$inputs = [
    "nom" => (isset($_POST["nom"]) && strlen($_POST["nom"] > 0)) ? $_POST["nom"] : "",
    "prenom" => (isset($_POST["prenom"]) && strlen($_POST["prenom"] > 0)) ? $_POST["prenom"] : "",
    "email" => (isset($_POST["email"]) && strlen($_POST["email"] > 0)) ? $_POST["email"] : "",
    "login" => (isset($_POST["login"]) && strlen($_POST["login"] > 0)) ? $_POST["login"] : "",
    "password" => (isset($_POST["password"]) && strlen($_POST["password"] > 0)) ? $_POST["password"] : "",
    "password_verify" => (isset($_POST["password_verify"]) && strlen($_POST["password_verify"] > 0)) ? $_POST["password_verify"] : "",
];

if (!isset($_POST["submit"])) {}
else if (strlen($inputs["nom"]) == 0
|| strlen($inputs["prenom"]) == 0
|| strlen($inputs["email"]) == 0
|| strlen($inputs["login"]) == 0
|| strlen($inputs["password"]) == 0
|| strlen($inputs["password_verify"]) == 0) // Si au moins un champ n'est pas rempli.
    $msgRetour = "Veuillez remplir tous les champs.";
else if (!Auth::passwordValidation($inputs["password"])) // Si le mdp n'est pas valide.
    $msgRetour = "Le mot de passe doit contenir au moins 8 caractères et un chiffre.";
else if ($inputs["password"] !== $inputs["password_verify"]) // Si le mdp et la verif sont différents.
    $msgRetour = "Les mots de passe sont différents.";
else if (UtilisateurDAO::existeLogin($inputs["login"])) // Si le login existe déjà.
    $msgRetour = "Erreur : Cet identifiant existe déjà.";
else {
    $passwordHash = password_hash($inputs["password"], Auth::$hashAlgo);
    unset($inputs["password"]);
    unset($inputs["password_verify"]);
    unset($_POST["password"]);
    unset($_POST["password_verify"]);
    $user = new Utilisateur(-1, $inputs["nom"], $inputs["prenom"], $inputs["email"], $inputs["login"], $passwordHash, Role::OP, true);

    UtilisateurDAO::insert($user);
    $user->setId((int)Connexion::getBD()->lastInsertId());
    session_start();
    $_SESSION["isLoggedIn"] = true;
    $_SESSION["user"] = $user;

    header("location: " . __DIR__ . "/main.php");
}


require_once(__DIR__ . "/../view/register.view.php");