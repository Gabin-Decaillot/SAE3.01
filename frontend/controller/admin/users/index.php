<?php

define('ACCESS_LEVEL', 'admin');
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$erreur = $_SESSION["flash_error"] ?? null;
unset($_SESSION["flash_error"]);

try {
    $users = HttpClient::get("/users/");
}
catch (RuntimeException $e) {
    $users = [];
    $erreur = $e->getMessage();
}

require_once("../../../view/admin/users/index.view.php");
