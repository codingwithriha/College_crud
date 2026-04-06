<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "../app/core/Router.php";

$url = isset($_GET['url']) ? $_GET['url'] : 'students';
// $url = isset($_GET['url']) ? $_GET['url'] : 'teachers';
$url = explode('/', filter_var(trim($url, '/'), FILTER_SANITIZE_URL));

$router = new Router();
$router->route($url);