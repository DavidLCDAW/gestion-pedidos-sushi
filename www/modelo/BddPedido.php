<?php

class BddPedido
{
    private static function ruta(): string
    {
        return BASE_PATH . "/files/pedidos.csv";
    }

    public static function addPedido(string $user, int $cantidadTotal): ?string
    {
        if ($cantidadTotal <= 0) {
            return "Debes seleccionar al menos un producto";
        }

        $file = fopen(self::ruta(), "a");
        if ($file === false) {
            return "No se pudo guardar el pedido";
        }

        $fecha = date("Y-m-d H:i:s");
        fputcsv($file, [$user, $fecha, $cantidadTotal], ",", escape: "\\");
        fclose($file);

        return null;
    }
}
