<?php
$ticket = $ticket ?? [];
?>
<section class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <h1 class="h3 mb-3">Ticket</h1>

        <div class="card shadow-sm">
            <div class="card-body">
                <p class="mb-2">
                    <strong>Cliente:</strong>
                    <?= htmlspecialchars($ticket["nombre"]) ?>
                </p>
                <p class="mb-2">
                    <strong>Fecha:</strong>
                    <?= htmlspecialchars($ticket["fecha"]) ?>
                </p>
                <p class="mb-0">
                    <strong>Importe:</strong>
                    <?= number_format($ticket["importe"], 2) ?> €
                </p>
            </div>
        </div>

        <a href="/pedidos.php" class="btn btn-primary mt-3">Volver a pedidos</a>
    </div>
</section>