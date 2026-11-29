<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");

if (!isset($_GET["id_mission"])) {
    header("location: index.php");
    exit();
}

require_once("../../../services/httpclient.php");

try {
    $data = HttpClient::delete("/missions/delete/" . $_GET["id_mission"]);
}
catch (RuntimeException $e) {
    
}
finally {
    header("location: index.php");
}

