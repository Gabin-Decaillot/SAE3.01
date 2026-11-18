<?php

require_once(__DIR__ . "/../model/utilisateur.class.php");
require_once(__DIR__ . "/../enum/role.php");

session_start();
if (!isset($_SESSION["isLoggedIn"])) {
    header("location: ./login.php");
    exit();
}

$user = $_SESSION["user"];

require_once(__DIR__ . "/../view/main.view.php");