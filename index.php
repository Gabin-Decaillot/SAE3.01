<?php
session_start();
if (isset($_SESSION["isLoggedIn"]) && $_SESSION["isLoggedin"] == true) {
    header("location: main.php");
}
else {
    header("location: ./controller/login.php");
}
