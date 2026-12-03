<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controlador/ProductoController.php";

AuthController::require_login();
AuthController::require_admin();

$errores = ProductoController::handleUpdateProducts();
$grouped = ProductoController::handleGetGroupedProducts();

$controller->render("carta", ["title" => "Gestion de carta", "grouped" => $grouped, "errores" => $errores]);
