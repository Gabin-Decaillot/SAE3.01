<?php

define('ACCESS_LEVEL', 'admin');
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$drones = HttpClient::get("/drones/");

require_once("../../../view/admin/drones/index.view.php");