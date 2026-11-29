<?php

// Évolution d'une grandeur pendant une mission

define("ACCESS_LEVEL", "op");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$erreur = null;
$serie = null;
$id_grandeur = isset($_GET["grandeur"]) ? (int)$_GET["grandeur"] : 0;

try {
    $missions = HttpClient::get("/missions/");

    $id_mission = isset($_GET["id_mission"]) ? (int)$_GET["id_mission"] : 0;
    if ($id_mission === 0) {
        foreach ($missions as $m) {
            if ($m["statut"] === "En cours") { $id_mission = (int)$m["id_mission"]; break; }
        }
        if ($id_mission === 0 && $missions) $id_mission = (int)$missions[0]["id_mission"];
    }

    if ($id_mission > 0) {
        $serie = HttpClient::get("/missions/$id_mission/serie" . ($id_grandeur ? "?grandeur=$id_grandeur" : ""));
        $id_grandeur = (int)($serie["grandeur"]["id_grandeur"] ?? $id_grandeur);
    }
}
catch (RuntimeException $e) {
    $missions = $missions ?? [];
    $erreur = $e->getMessage();
}

if (isset($_GET["partial"])) {
    require_once(__DIR__ . "/../../view/op/graphique_donnees.view.php");
    exit();
}

require_once(__DIR__ . "/../../view/op/graphique.view.php");
