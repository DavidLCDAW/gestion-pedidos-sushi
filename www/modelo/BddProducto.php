<?php
require_once BASE_PATH . "/modelo/Producto.php";

/**
 * Modelo de acceso a los productos guardados en menu.csv
 */
class BddProducto
{
    /**
     * Devuelve la ruta absoluta del fichero del menú
     *
     * @return string Ruta del fichero menu.csv
     */
    private static function ruta(): string
    {
        return BASE_PATH . "/files/menu.csv";
    }

    /**
     * Lee el menú y devuelve todos los productos
     * asignando el id según la posición de cada fila
     *
     * @return Producto[] Lista de productos
     */
    public static function getProducts(): array
    {
        $file = fopen(self::ruta(), "r");
        $productos = [];
        $id = 1;

        while (($fila = fgetcsv($file, separator: "\t", escape: "\\")) !== false) {
            $fila = array_pad($fila, 6, "");
            $productos[] = new Producto(
                $id++,
                $fila[0],
                $fila[1],
                $fila[2],
                $fila[3],
                $fila[4],
            );
        }

        fclose($file);
        return $productos;
    }

    /**
     * Devuelve los productos agrupados por categoría
     *
     * @return array<string, Producto[]> Productos indexados por categoría
     */
    public static function getGroupedByCategory(): array
    {
        $grouped = [];

        foreach (self::getProducts() as $producto) {
            $grouped[$producto->category][] = $producto;
        }

        return $grouped;
    }

    /**
     * Reemplaza en el CSV los productos recibidos y reescribe el fichero
     * usando el id como número de fila
     *
     * @param array $productos Productos nuevos indexados por id
     * @return string|null Mensaje de error o null si se guardó correctamente
     */
    public static function updateProducts(array $productos): ?string
    {
        $file = fopen(self::ruta(), "r");
        if ($file === false) {
            return "No se pudo abrir el menú";
        }

        $filas = [];
        while (($fila = fgetcsv($file, separator: "\t", escape: "\\")) !== false) {
            $filas[] = array_pad($fila, 5, "");
        }
        fclose($file);

        foreach ($productos as $id => $datos) {
            $indice = (int)$id - 1;

            if (!isset($filas[$indice])) {
                return "Producto no encontrado";
            }

            $filas[$indice] = [
                $datos["category"],
                $datos["name"],
                $datos["price"],
                $datos["image"],
                $datos["alergenos"],
            ];
        }

        $file = fopen(self::ruta(), "w");
        if ($file === false) {
            return "No se pudo guardar el menú";
        }

        foreach ($filas as $fila) {
            fputcsv($file, $fila, "\t", '"', "\\");
        }
        fclose($file);

        return null;
    }

    /**
     * Añade un producto nuevo al final del CSV
     *
     * @param array $datos Datos del producto que se va a añadir
     * @return string|null Mensaje de error o null si se guardó correctamente
     */
    public static function addProduct(array $datos): ?string
    {
        $file = fopen(self::ruta(), "a");
        if ($file === false) {
            return "No se pudo abrir el menú";
        }

        fputcsv($file, [
            $datos["category"],
            $datos["name"],
            $datos["price"],
            $datos["image"],
            $datos["alergenos"],
        ], "\t", '"', "\\");

        fclose($file);

        return null;
    }
}
