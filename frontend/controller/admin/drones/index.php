<?php

define('ACCESS_LEVEL', 'admin');
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$erreur = $_SESSION["flash_error"] ?? null;
unset($_SESSION["flash_error"]);

try {
    $drones = HttpClient::get("/drones/");
}
catch (RuntimeException $e) {
    $drones = [];
    $erreur = $e->getMessage();
}

require_once("../../../view/admin/drones/index.view.php");
