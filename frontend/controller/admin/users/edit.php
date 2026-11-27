<?php

error_reporting(E_ALL); ini_set("display_errors", 1);
define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$op = isset($_GET["op"]) ? $_GET["op"] : "";
$id_user = isset($_GET["id_utilisateur"]) ? $_GET["id_utilisateur"] : "";

if ($op === "m") {
    $data = HttpClient::get("/users/". $id_user);
    $drone = $data["utilisateur"];
}

if (isset($_POST["submit"])) {
    $body = [
        "nom" => $_POST["nom"],
        "prenom" => $_POST["prenom"],
        "email" => $_POST["email"],
        "login" => $_POST["login"],
        "password_hash" => $_POST["password"],
        "code_role" => $_POST["role"],
        "actif" => $_POST["actif"], 
        "user" => $_SESSION["user"]->toArray()
    ];

    try {
        if ($op === "a")        $data = HttpClient::post("/users/new", $body);
        else if ($op === "m")   $data = HttpClient::put("/users/update/" . $id_user, $body);
        else                    throw new Error("Opération non permise.");

        header("location: index.php");
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once("../../../view/admin/users/edit.view.php");