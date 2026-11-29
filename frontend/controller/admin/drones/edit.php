<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$op = isset($_GET["op"]) ? $_GET["op"] : "";
$id_drone = isset($_GET["id_drone"]) ? $_GET["id_drone"] : "";

if ($op !== "a" && $op !== "m") {
    header("location: index.php");
    exit();
}

if ($op === "m") {
    try {
        $data = HttpClient::get("/drones/" . urlencode($id_drone));
        $drone = $data["drone"] ?? $data;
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
        "modele" => $_POST["modele"],
        "description" => $_POST["description"],
        "user" => $_SESSION["user"]->toArray()
    ];

    try {
        if ($op === "a")    HttpClient::post("/drones/new", $body);
        else                HttpClient::put("/drones/update/" . urlencode($id_drone), $body);

        header("location: index.php");
        exit();
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once("../../../view/admin/drones/edit.view.php");