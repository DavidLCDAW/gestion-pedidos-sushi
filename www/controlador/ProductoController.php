<?php
require_once BASE_PATH . "/modelo/BddProducto.php";

/**
 * Controlador con la lógica relacionada con los productos
 */
class ProductoController
{
    /**
     * Devuelve todos los productos del menú
     *
     * @return Producto[] Lista de productos
     */
    public static function handleGetProducts(): array
    {
        return BddProducto::getProducts();
    }

    /**
     * Devuelve los productos agrupados por categoría
     *
     * @return array<string, Producto[]> Productos indexados por categoría
     */
    public static function handleGetGroupedProducts(): array
    {
        return BddProducto::getGroupedByCategory();
    }

    /**
     * Procesa el formulario de edición de la carta,
     * valida los campos y guarda los cambios en el CSV
     *
     * @return string|null Mensaje de error o null si se guardó correctamente
     */
    public static function handleUpdateProducts(): ?string
    {
        if (!isset($_POST["update_products"])) {
            return null;
        }

        $productos = $_POST["productos"] ?? [];
        if (empty($productos)) {
            return "No hay productos para actualizar";
        }

        $datos = [];

        foreach ($productos as $id => $producto) {
            if (!is_array($producto)) {
                continue;
            }

            $category  = trim($producto["category"] ?? "");
            $name      = trim($producto["name"] ?? "");
            $price     = trim($producto["price"] ?? "");
            $image     = trim($producto["image"] ?? "");
            $alergenos = trim($producto["alergenos"] ?? "");

            if ($name === "" || $category === "") {
                return "El nombre y la categoría no pueden estar vacíos";
            }

            if (!is_numeric($price) || (float)$price < 0) {
                return "El precio debe ser un número válido";
            }

            $datos[(int)$id] = [
                "category"  => $category,
                "name"      => $name,
                "price"     => number_format((float)$price, 2, ".", ""),
                "image"     => $image,
                "alergenos" => $alergenos,
            ];
        }

        return BddProducto::updateProducts($datos);
    }

    /**
     * Procesa el formulario de alta de un producto nuevo,
     * valida los campos, lo guarda en el CSV y redirige a la carta
     *
     * @return string|null Mensaje de error o null si no se está añadiendo un producto
     */
    public static function handleAddProduct(): ?string
    {
        if (!isset($_POST["add_product"])) {
            return null;
        }

        $producto = $_POST["nuevo_producto"] ?? [];
        if (!is_array($producto)) {
            return "Datos del producto no válidos";
        }

        $producto = array_filter($producto, "is_string");

        $category  = trim($producto["category"] ?? "");
        $name      = trim($producto["name"] ?? "");
        $price     = trim($producto["price"] ?? "");
        $image     = trim($producto["image"] ?? "");
        $alergenos = trim($producto["alergenos"] ?? "");

        if ($name === "" || $category === "") {
            return "El nombre y la categoría no pueden estar vacíos";
        }

        if (!is_numeric($price) || (float)$price < 0) {
            return "El precio debe ser un número válido";
        }

        $error = BddProducto::addProduct([
            "category"  => $category,
            "name"      => $name,
            "price"     => number_format((float)$price, 2, ".", ""),
            "image"     => $image,
            "alergenos" => $alergenos,
        ]);

        if ($error !== null) {
            return $error;
        }

        header("Location: /carta.php");
        exit;
    }
}
