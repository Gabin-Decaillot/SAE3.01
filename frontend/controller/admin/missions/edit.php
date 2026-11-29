<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$op = isset($_GET["op"]) ? $_GET["op"] : "";
$id_mission = isset($_GET["id_mission"]) ? $_GET["id_mission"] : "";

if ($op === "m") {
    $data = HttpClient::get("/missions/". $id_mission);
    $mission = $data["mission"];
    $mission["date_prevue"] = date_format(new DateTimeImmutable($mission["date_prevue"]), "Y-m-d\TH:i");
}

var_dump($mission);

$users = HttpClient::get("/users/");
$drones = HttpClient::get("/drones/");
$statut = HttpClient::get("/statuts_mission/");

$opt_drones = "";
foreach ($drones as $drone) {
    $opt_drones .= "<option value='" . $drone["id_drone"] . "'>" . $drone["nom"] . "</option>";
}

$opt_users = "";
foreach ($users as $u) {
    $opt_users .= "<option value='" . $u["id_utilisateur"] . "'>" . $u["nom"] . " " . $u["prenom"] . "</option>";
}

$opt_statut = "";
foreach ($statut as $s) {
    $opt_statut .= "<option value='$s'>$s</option>";
}

if (isset($_POST["submit"])) {
    $body = [
        "nom" => $_POST["nom"],
        "description" => $_POST["description"],
        "date_prevue" => $_POST["date_prevue"],
        "id_drone" => $_POST["id_drone"],
        "id_utilisateur" => $_POST["id_utilisateur"],
        "code_statut" => $_POST["code_statut"]
    ];

    try {
        if ($op === "a")        $data = HttpClient::post("/missions/new", $body);
        else if ($op === "m")   $data = HttpClient::put("/missions/update/" . $id_mission, $body);
        else                    throw new Error("Opération non permise.");

        header("location: index.php");
    }
    catch (RuntimeException $e) {
        $msgRetour = $e->getMessage();
    }
}

require_once("../../../view/admin/missions/edit.view.php");