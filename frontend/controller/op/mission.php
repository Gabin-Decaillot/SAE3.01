<?php

// Détail d'une mission + lancement / arrêt de l'acquisition simulée

define("ACCESS_LEVEL", "op");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$id_mission = isset($_GET["id_mission"]) ? (int)$_GET["id_mission"] : 0;
if ($id_mission <= 0) {
    header("location: missions.php");
    exit();
}

// Lancement / arrêt (POST puis redirection)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $action = $_POST["action"] === "stop" ? "stop" : "start";
    try {
        HttpClient::post("/missions/$id_mission/$action", ["user" => $_SESSION["user"]->toArray()]);
    }
    catch (RuntimeException $e) {
        $_SESSION["flash_error"] = $e->getMessage();
    }
    header("location: mission.php?id_mission=$id_mission");
    exit();
}

$erreur = $_SESSION["flash_error"] ?? null;
unset($_SESSION["flash_error"]);

try {
    $data = HttpClient::get("/missions/$id_mission");
    $mission = $data["mission"] ?? $data;
}
catch (RuntimeException $e) {
    $_SESSION["flash_error"] = $e->getMessage();
    header("location: missions.php");
    exit();
}

require_once(__DIR__ . "/../../view/op/mission.view.php");
