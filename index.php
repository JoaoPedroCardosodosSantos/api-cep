<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/CepController.php';

$db = (new Database())->getConnection();
$controller = new CepController($db);

$method = $_SERVER['REQUEST_METHOD'];
$params = $_GET;

$controller->processRequest($method, $params);
?>