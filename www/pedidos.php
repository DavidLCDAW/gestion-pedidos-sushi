<?php
require_once __DIR__ . "/config.php";

AuthController::require_login();
$controller->render("pedidos", ["title" => "Pedidos"]);
