<?php
require_once BASE_PATH . "/modelo/Producto.php";

class BddProducto
{
    private static function ruta(): string
    {
        return BASE_PATH . "/files/menu.csv";
    }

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

    public static function getGroupedByCategory(): array
    {
        $grouped = [];

        foreach (self::getProducts() as $producto) {
            $grouped[$producto->category][] = $producto;
        }

        return $grouped;
    }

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
}
