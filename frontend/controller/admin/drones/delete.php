<?php

define("ACCESS_LEVEL", "admin");
require_once("../../init.php");

if (!isset($_GET["id_drone"])) {
    header("location: index.php");
    exit();
}

require_once("../../../services/httpclient.php");

var_dump($_SESSION["user"]);
echo "<br>";

$user = $_SESSION["user"];

var_dump(json_encode($user->toArray()));

try {
    $data = HttpClient::delete("/drones/delete/" . $_GET["id_drone"], ["user" => $user->toArray()]);
}
catch (RuntimeException $e) {
    
}
finally {
    header("location: index.php");
}

