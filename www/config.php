<?php
session_start();
define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/controlador/index.php';
$controller = new Controller();
