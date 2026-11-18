<?php

require_once(__DIR__ . "/../config/config.php");
require_once(PATH . "/model/utilisateur.class.php");

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$level = defined('ACCESS_LEVEL') ? ACCESS_LEVEL : "login";
if ($level === "public") {

}
else if ($level === "op") {
    if (!isset($_SESSION["isLoggedIn"])) {
        header("location: " . URL . "/controller/auth/login.php");
        exit();
    }

    $user = $_SESSION["user"];

    if (isset($_SESSION["isLoggedIn"]) && $user->getRole() !== Role::OP) {
        header("location: " . URL . "/controller/admin/index.php");
        exit();
    }
}
else if ($level === "admin") {
    if (!isset($_SESSION["isLoggedIn"])) {
        header("location: " . URL . "/controller/auth/login.php");
        exit();
    }

    $user = $_SESSION["user"];

    if (isset($_SESSION["isLoggedIn"]) && $user->getRole() !== Role::ADMIN) {
        header("location: " . URL . "/controller/op/index.php");
        exit();
    }
}