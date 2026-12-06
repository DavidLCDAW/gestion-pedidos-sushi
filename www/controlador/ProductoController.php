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
}
