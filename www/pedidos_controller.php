<?php

function addProducts(): array
{
    $productos_pedidos = $_POST["productos_pedidos"] ?? [];

    if (!is_array($productos_pedidos)) {
        return [];
    }

    $productos = getProductsByCategories();
    $productosPorId = [];

    foreach ($productos as $producto) {
        $productosPorId[$producto["id"]] = $producto;
    }

    $pedido = [];

    foreach ($productos_pedidos as $idPedido => $cantidad) {
        $idPedido = (int)$idPedido;
        $cantidad = (int)$cantidad;

        if (!array_key_exists($idPedido, $productosPorId) || $cantidad <= 0) {
            continue;
        }

        $producto = $productosPorId[$idPedido];
        $precio = (float)$producto["precio"];
        $pedido[] = [
            "id" => $producto["id"],
            "nombre" => $producto["nombre"],
            "cantidad" => $cantidad,
            "precio" => $precio,
            "subtotal" => $cantidad * $precio,
        ];
    }

    return $pedido;
}
