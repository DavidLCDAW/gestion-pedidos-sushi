<?php
session_start();
define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/controlador/index.php';
require_once BASE_PATH . '/controlador/AuthController.php';
$controller = new Controller();
$loginErrores = AuthController::handleLogin();
