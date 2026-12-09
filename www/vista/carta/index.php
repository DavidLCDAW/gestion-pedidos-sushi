<?php
$grouped = $grouped ?? [];
$errores = $errores ?? "";
$mostrarNuevo = $mostrarNuevo ?? false;
$nuevoProducto = $nuevoProducto ?? [];
?>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errores) ?></div>
<?php endif; ?>

<?php if ($mostrarNuevo): ?>
    <section id="add-product" class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Añadir producto</h2>

            <form action="carta.php" method="post">
                <input type="hidden" name="add_product" value="1">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo_category">Categoría</label>
                        <input type="text" class="form-control" id="nuevo_category" name="nuevo_producto[category]" value="<?= htmlspecialchars($nuevoProducto["category"] ?? "") ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="nuevo_name">Nombre</label>
                        <input type="text" class="form-control" id="nuevo_name" name="nuevo_producto[name]" value="<?= htmlspecialchars($nuevoProducto["name"] ?? "") ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="nuevo_price">Precio (€)</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="nuevo_price" name="nuevo_producto[price]" value="<?= htmlspecialchars($nuevoProducto["price"] ?? "") ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="nuevo_image">Imagen</label>
                        <input type="text" class="form-control" id="nuevo_image" name="nuevo_producto[image]" value="<?= htmlspecialchars($nuevoProducto["image"] ?? "") ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="nuevo_alergenos">Alérgenos</label>
                        <input type="text" class="form-control" id="nuevo_alergenos" name="nuevo_producto[alergenos]" value="<?= htmlspecialchars($nuevoProducto["alergenos"] ?? "") ?>">
                    </div>
                </div>

                <button class="btn btn-success mt-3" type="submit">Añadir producto</button>
                <a class="btn btn-secondary mt-3" href="carta.php">Cancelar</a>
            </form>
        </div>
    </section>
<?php endif; ?>

<form action="carta.php" method="post">
    <input type="hidden" name="update_products" value="1">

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
                            <div class="card-body d-flex flex-column gap-2">
                                <div>
                                    <label class="form-label" for="name_<?= $product->id ?>">Nombre</label>
                                    <input type="text" class="form-control" id="name_<?= $product->id ?>" name="productos[<?= $product->id ?>][name]" value="<?= htmlspecialchars($product->name) ?>" required>
                                </div>

                                <div>
                                    <label class="form-label" for="category_<?= $product->id ?>">Categoría</label>
                                    <input type="text" class="form-control" id="category_<?= $product->id ?>" name="productos[<?= $product->id ?>][category]" value="<?= htmlspecialchars($product->category) ?>" required>
                                </div>

                                <div>
                                    <label class="form-label" for="price_<?= $product->id ?>">Precio (€)</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="price_<?= $product->id ?>" name="productos[<?= $product->id ?>][price]" value="<?= htmlspecialchars((string)$product->price) ?>" required>
                                </div>

                                <div>
                                    <label class="form-label" for="image_<?= $product->id ?>">Imagen</label>
                                    <input type="text" class="form-control" id="image_<?= $product->id ?>" name="productos[<?= $product->id ?>][image]" value="<?= htmlspecialchars($product->image) ?>">
                                    <?php if (!empty($product->image)): ?>
                                        <img class="card-img object-fit-contain mt-2" width="100" height="100" src="./files/imagenes/<?= htmlspecialchars($product->image) ?>" alt="sushi">
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <label class="form-label" for="alergenos_<?= $product->id ?>">Alérgenos</label>
                                    <input type="text" class="form-control" id="alergenos_<?= $product->id ?>" name="productos[<?= $product->id ?>][alergenos]" value="<?= htmlspecialchars($product->alergenos) ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Tarjeta para añadir un producto a esta categoría -->
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="carta.php?add=1&amp;category=<?= urlencode($category) ?>#add-product" class="card h-100 shadow-sm text-decoration-none text-secondary">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center gap-2">
                            <span class="display-4 lh-1">+</span>
                            <span class="small">Añadir producto</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>
    <?php endforeach; ?>

    <button class="btn btn-primary mt-3" type="submit">Guardar cambios</button>
</form>
