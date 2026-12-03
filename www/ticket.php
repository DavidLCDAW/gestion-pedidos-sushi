<?php
require_once __DIR__ . "/config.php";

AuthController::require_login();

$ticket = $_SESSION["ticket"] ?? null;
if ($ticket === null) {
    header("Location: /pedidos.php");
    exit;
}

$controller->render("ticket", ["title" => "Ticket", "ticket" => $ticket]);

unset($_SESSION["ticket"]);
