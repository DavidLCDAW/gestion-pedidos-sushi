<?php
require_once BASE_PATH . "/modelo/BddPedido.php";
require_once BASE_PATH . "/modelo/BddProducto.php";

class PedidoController
{
    /**
     * Método estático para crear un pedido
     * guarda informacion en el csv
     * además redirige al usuario con la información de la
     * factura
     */
    public static function handleCrearPedido(): ?string
    {
        if (!isset($_POST["create_order"])) {
            return null;
        }

        $cantidadTotal = 0;
        $importe = 0.0;

        foreach (BddProducto::getProducts() as $producto) {
            $cantidad = (int)($_POST["productos_pedidos"][$producto->id] ?? 0);

            if ($cantidad > 0) {
                $cantidadTotal += $cantidad;
                $importe += $producto->price * $cantidad;
            }
        }

        $error = BddPedido::addPedido($_SESSION["user"]["name"], $cantidadTotal, $importe);
        if ($error !== null) {
            return $error;
        }

        $_SESSION["ticket"] = [
            "nombre"  => $_SESSION["user"]["name"],
            "importe" => $importe,
            "fecha"   => date("Y-m-d H:i:s"),
        ];

        header("Location: /ticket.php");
        exit;
    }

    public static function handleGetMejoresClientes(): array
    {
        return BddPedido::getMejoresClientes();
    }
}
