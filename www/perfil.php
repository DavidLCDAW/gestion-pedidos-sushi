<?php
require_once __DIR__ . "/config.php";

$errores = AuthController::handleRegister() ?? AuthController::handleUpdate();

$controller->render("profile", ["title" => "Perfil", "errores" => $errores]);
