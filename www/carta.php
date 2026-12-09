<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/controlador/ProductoController.php";

AuthController::require_login();
AuthController::require_admin();

$errores = ProductoController::handleAddProduct()
    ?? ProductoController::handleUpdateProducts();

$mostrarNuevo = isset($_GET["add"]) || isset($_POST["add_product"]);

$nuevoProducto = $_POST["nuevo_producto"] ?? [];
if (!is_array($nuevoProducto)) {
    $nuevoProducto = [];
}
$nuevoProducto = array_filter($nuevoProducto, "is_string");

if (!isset($nuevoProducto["category"]) || $nuevoProducto["category"] === "") {
    $categoriaNueva = $_GET["category"] ?? "";
    $nuevoProducto["category"] = is_string($categoriaNueva) ? $categoriaNueva : "";
}

$grouped = ProductoController::handleGetGroupedProducts();

$controller->render("carta", [
    "title" => "Gestion de carta",
    "grouped" => $grouped,
    "errores" => $errores,
    "mostrarNuevo" => $mostrarNuevo,
    "nuevoProducto" => $nuevoProducto,
]);
