<?php
require_once __DIR__ . "/config.php";

$controller->render("profile", ["title" => "Perfil"]);

$errores = AuthController::handleRegister();
