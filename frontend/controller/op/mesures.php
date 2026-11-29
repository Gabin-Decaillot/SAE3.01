<?php

// Dernières mesures d'une mission (rafraîchies automatiquement par la vue)

define("ACCESS_LEVEL", "op");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$erreur = null;
$mesures = [];
$acquisition = null;

try {
    $missions = HttpClient::get("/missions/");

    // Mission choisie, sinon la première en cours, sinon la première de la liste
    $id_mission = isset($_GET["id_mission"]) ? (int)$_GET["id_mission"] : 0;
    if ($id_mission === 0) {
        foreach ($missions as $m) {
            if ($m["statut"] === "En cours") { $id_mission = (int)$m["id_mission"]; break; }
        }
        if ($id_mission === 0 && $missions) $id_mission = (int)$missions[0]["id_mission"];
    }

    if ($id_mission > 0) {
        $data = HttpClient::get("/missions/$id_mission/mesures");
        $mesures = $data["mesures"] ?? [];
        $acquisition = $data["acquisition"] ?? null;
    }
}
catch (RuntimeException $e) {
    $missions = $missions ?? [];
    $erreur = $e->getMessage();
}

// Appel de rafraîchissement : on ne renvoie que la zone de données
if (isset($_GET["partial"])) {
    require_once(__DIR__ . "/../../view/op/mesures_donnees.view.php");
    exit();
}

require_once(__DIR__ . "/../../view/op/mesures.view.php");
