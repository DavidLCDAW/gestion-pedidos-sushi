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
}
