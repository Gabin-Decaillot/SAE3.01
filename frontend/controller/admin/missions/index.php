<?php

define('ACCESS_LEVEL', 'admin');
require_once("../../init.php");
require_once("../../../services/httpclient.php");

$missions = HttpClient::get("/missions/");

require_once("../../../view/admin/missions/index.view.php");