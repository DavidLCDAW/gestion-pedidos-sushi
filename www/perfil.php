<?php
require_once __DIR__ . "/config.php";

if (isset($_POST["register"])) {
    $errores = AuthController::handleRegister();
} else if (isset($_POST["update"])) {
    $errores = AuthController::handleUpdate();
}

$controller->render("profile", ["title" => "Perfil", "errores" => $errores]);
