<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");
require_once("../../../services/httpclient.php");

if (isset($_GET["id_utilisateur"])) {
    try {
        HttpClient::delete("/users/delete/" . urlencode($_GET["id_utilisateur"]), ["user" => $_SESSION["user"]->toArray()]);
    }
    catch (RuntimeException $e) {
        $_SESSION["flash_error"] = $e->getMessage();
    }
}

header("location: index.php");
exit();
