<?php
$grouped = $grouped ?? [];
$errores = $errores ?? "";
?>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errores) ?></div>
<?php endif; ?>

<form action="#" method="post">

    <?php foreach ($grouped as $category => $products): ?>
        <section class="my-5">
            <!-- Título de la categoría -->
            <h2 class="mb-3 border-bottom pb-2">
                <?= htmlspecialchars($category) ?>
            </h2>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column gap-5">
                                <h5 class="card-title">
                                    <?= htmlspecialchars($product->name) ?>
                                </h5>
                                <div>
                                    <img class="card-img object-fit-contain" width="100" height="200" src="./files/imagenes/<?= htmlspecialchars($product->image) ?>" alt="sushi">
                                </div>
                                <div class="mt-auto d-flex flex-column gap-2">
                                    <div>
                                        <p><?= $product->price ?>€</p>
                                        <?php $alergenos = array_filter(array_map('trim', explode(',', $product->alergenos))); ?>
                                        <?php if ($alergenos): ?>
                                            <div class="d-flex flex-wrap gap-1">
                                                <?php foreach ($alergenos as $alergeno): ?>
                                                    <span class="badge text-bg-warning"><?= htmlspecialchars($alergeno) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <input type="number" name="productos_pedidos[<?= $product->id ?>]" min=0 value="0" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
    <?php endforeach ?>
    <input type="hidden" name="create_order">
    <button class="btn btn-primary mt-3" type="submit">Generar Pedido</button>
</form>