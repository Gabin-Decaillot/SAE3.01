<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");

if (!isset($_GET["id_drone"])) {
    header("location: index.php");
    exit();
}

require_once("../../../services/httpclient.php");

try {
    $data = HttpClient::delete("/drones/delete/" . $_GET["id_drone"]);
}
catch (RuntimeException $e) {
    
}
finally {
    header("location: index.php");
}

