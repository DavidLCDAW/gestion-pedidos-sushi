<?php
$clientes = $clientes ?? [];
?>

<h1 class="h3 mb-3">Mejores clientes</h1>

<?php if (empty($clientes)): ?>
    <div class="alert alert-info">Todavía no hay pedidos registrados.</div>
<?php else: ?>
    <p class="text-muted">Clientes ordenados de mayor a menor gasto total.</p>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Cliente</th>
                    <th scope="col" class="text-end">Gasto total</th>
                </tr>
            </thead>
            <tbody>
                <?php $posicion = 1; ?>
                <?php foreach ($clientes as $nombre => $total): ?>
                    <tr>
                        <td><?= $posicion++ ?></td>
                        <td><?= htmlspecialchars(ucfirst($nombre)) ?></td>
                        <td class="text-end"><?= number_format($total, 2) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
