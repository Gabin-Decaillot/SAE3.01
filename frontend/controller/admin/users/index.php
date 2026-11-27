<?php

define('ACCESS_LEVEL', 'admin');
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$users = HttpClient::get("/users/");

require_once("../../../view/admin/users/index.view.php");