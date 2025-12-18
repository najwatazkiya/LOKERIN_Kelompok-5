<?php
session_start();

require_once "config/database.php";
require_once "App.php";

$db = new Database();
$conn = $db->connect();

$app = new App($conn);
$app->run();
