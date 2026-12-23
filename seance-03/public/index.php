<?php
session_start();
include __DIR__ . '/../src/config.php';
include __DIR__ . '/../src/router.php';
include __DIR__ . '/../src/actions.php';
include __DIR__ . '/../src/helpers.php';

header('Content-Type: text/html; charset=UTF-8');

$routes = require __DIR__ . '/../src/routes.php';

$Methode = $_SERVER['REQUEST_METHOD'] ;
$URI = $_SERVER['REQUEST_URI'] ;
$Chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$Requête  = $_SERVER['QUERY_STRING'] ?? '';

repartir($Methode, chemin_courant(),$routes);
