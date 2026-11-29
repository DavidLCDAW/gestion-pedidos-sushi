<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controlador/ProductoController.php";

AuthController::require_login();

$products = ProductoController::handleGetProducts();


$controller->render("pedidos", ["title" => "Pedidos", "products" => $products]);
