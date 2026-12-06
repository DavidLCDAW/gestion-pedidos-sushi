<?php

/**
 * Modelo de acceso a los pedidos guardados en pedidos.csv
 */
class BddPedido
{
    /**
     * Devuelve la ruta absoluta del fichero de pedidos
     *
     * @return string Ruta del fichero pedidos.csv
     */
    private static function ruta(): string
    {
        return BASE_PATH . "/files/pedidos.csv";
    }

    /**
     * Añade un pedido al CSV con usuario, fecha, cantidad total e importe
     *
     * @param string $user Nombre del usuario que realiza el pedido
     * @param int $cantidadTotal Número total de unidades
     * @param float $importe Importe total del pedido en euros
     * @return string|null Mensaje de error o null si se guardó correctamente
     */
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

    /**
     * Lee el CSV, agrupa los pedidos por usuario,
     * suma sus importes y los ordena de mayor a menor
     *
     * @return array<string, float> Gasto total indexado por nombre de cliente
     */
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
