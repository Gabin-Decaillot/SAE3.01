<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$op = isset($_GET["op"]) ? $_GET["op"] : "";
$id_drone = isset($_GET["id_drone"]) ? $_GET["id_drone"] : "";

if ($op === "m") {
    $data = HttpClient::get("/drones/". $id_drone);
    $drone = $data["drone"];
}

if (isset($_POST["submit"])) {
    $body = [
        "nom" => $_POST["nom"],
        "modele" => $_POST["modele"],
        "description" => $_POST["description"],
        "user" => $_SESSION["user"]->toArray()
    ];

    try {
        if ($op === "a")        $data = HttpClient::post("/drones/new", $body);
        else if ($op === "m")   $data = HttpClient::put("/drones/update/" . $id_drone, $body);
        else                    throw new Error("Opération non permise.");

        header("location: index.php");
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once("../../../view/admin/drones/edit.view.php");