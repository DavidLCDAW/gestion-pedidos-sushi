<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controlador/ProductoController.php";
require_once __DIR__ . "/controlador/PedidoController.php";

AuthController::require_login();

$pedido = PedidoController::handleCrearPedido();

$grouped = ProductoController::handleGetGroupedProducts();

$controller->render("pedidos", ["title" => "Pedidos", "grouped" => $grouped, "errores" => $pedido]);
