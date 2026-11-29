<?php

// Recherche de missions

define("ACCESS_LEVEL", "op");
require_once(__DIR__ . "/../init.php");
require_once(__DIR__ . "/../../services/httpclient.php");

$statuts = ["Toutes", "Prévue", "En cours", "Terminée", "Annulée"];

$filtres = [
    "q"      => trim($_GET["q"] ?? ""),
    "drone"  => $_GET["drone"] ?? "",
    "du"     => $_GET["du"] ?? "",
    "au"     => $_GET["au"] ?? "",
    "statut" => in_array($_GET["statut"] ?? "", $statuts, true) ? $_GET["statut"] : "Toutes",
];

$erreur = $_SESSION["flash_error"] ?? null;
unset($_SESSION["flash_error"]);

try {
    $drones = HttpClient::get("/drones/");
    $query = array_filter($filtres, fn($v, $k) => $v !== "" && !($k === "statut" && $v === "Toutes"), ARRAY_FILTER_USE_BOTH);
    $missions = HttpClient::get("/missions/" . ($query ? "?" . http_build_query($query) : ""));
}
catch (RuntimeException $e) {
    $drones = [];
    $missions = [];
    $erreur = $e->getMessage();
}

require_once(__DIR__ . "/../../view/op/missions.view.php");
