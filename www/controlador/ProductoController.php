<?php
require_once BASE_PATH . "/modelo/BddProducto.php";

class ProductoController
{
    public static function handleGetProducts(): array
    {
        $products = BddProducto::getProducts();
        return $products;
    }
}
