<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$op = isset($_GET["op"]) ? $_GET["op"] : "";
$id_user = isset($_GET["id_utilisateur"]) ? $_GET["id_utilisateur"] : "";

if ($op !== "a" && $op !== "m") {
    header("location: index.php");
    exit();
}

if ($op === "m") {
    try {
        $data = HttpClient::get("/users/" . urlencode($id_user));
        $utilisateur = $data["utilisateur"] ?? $data;
    }
    catch (RuntimeException $e) {
        $_SESSION["flash_error"] = $e->getMessage();
        header("location: index.php");
        exit();
    }
}

if (isset($_POST["submit"])) {
    $body = [
        "nom" => $_POST["nom"],
        "prenom" => $_POST["prenom"],
        "email" => $_POST["email"],
        "login" => $_POST["login"],
        "code_role" => $_POST["role"],
        "actif" => (int)$_POST["actif"],
        "user" => $_SESSION["user"]->toArray()
    ];

    // En modification, un mot de passe vide signifie "ne pas le changer"
    if ($op === "a" || $_POST["password"] !== "")
        $body["password_hash"] = $_POST["password"];

    try {
        if ($op === "a")    HttpClient::post("/users/new", $body);
        else                HttpClient::put("/users/update/" . urlencode($id_user), $body);

        header("location: index.php");
        exit();
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once("../../../view/admin/users/edit.view.php");
