<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controlador/PedidoController.php";

AuthController::require_login();
AuthController::require_admin();

$clientes = PedidoController::handleGetMejoresClientes();

$controller->render("mejores_clientes", ["title" => "Mejores clientes", "clientes" => $clientes]);
