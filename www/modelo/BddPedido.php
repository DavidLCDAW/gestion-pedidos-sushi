<?php

class BddPedido
{
    private static function ruta(): string
    {
        return BASE_PATH . "/files/pedidos.csv";
    }

    public static function addPedido(string $user, int $cantidadTotal, float $importe): ?string
    {
        if ($cantidadTotal <= 0) {
            return "Debes seleccionar al menos un producto";
        }

        $file = fopen(self::ruta(), "a");
        if ($file === false) {
            return "No se pudo guardar el pedido";
        }

        $fecha = date("Y-m-d H:i:s");
        fputcsv($file, [$user, $fecha, $cantidadTotal, $importe], ",", escape: "\\");
        fclose($file);

        return null;
    }

    public static function getMejoresClientes(): array
    {
        $file = fopen(self::ruta(), "r");
        if ($file === false) {
            return [];
        }

        $gastos = [];

        while (($fila = fgetcsv($file, separator: ",", escape: "\\")) !== false) {
            $fila = array_pad($fila, 4, "");

            $user    = trim($fila[0]);
            $importe = (float)$fila[3];

            if ($user === "") {
                continue;
            }

            $gastos[$user] = ($gastos[$user] ?? 0.0) + $importe;
        }

        fclose($file);

        arsort($gastos);

        return $gastos;
    }
}
