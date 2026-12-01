<?php
require_once BASE_PATH . "/modelo/BddPedido.php";
class PedidoController
{

    public static function handleCrearPedido(): ?string
    {
        if (!isset($_POST["create_order"])) {
            return null;
        }

        $productos_pedidos = $_POST["productos_pedidos"] ?? [];
        $cantidadTotal = 0;

        foreach ($productos_pedidos as $cantidad) {
            if ((int)$cantidad > 0) {
                $cantidadTotal += (int)$cantidad;
            }
        }

        return BddPedido::addPedido($_SESSION["user"]["name"], $cantidadTotal);
    }
}
