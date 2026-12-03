<?php
require_once __DIR__ . "/config.php";

AuthController::require_login();
AuthController::require_admin();

$products = ProductoController::handleGetProducts();

$controller->render("carta", ["title" => "Gestion de carta", "products" => $products]);
