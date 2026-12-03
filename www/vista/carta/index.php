<?php
$grouped = $grouped ?? [];
$errores = $errores ?? "";
?>

<?php if (!empty($errores)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($errores) ?></div>
<?php endif; ?>

<form action="#" method="post">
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
            </div>
        </section>
    <?php endforeach; ?>

    <button class="btn btn-primary mt-3" type="submit">Guardar cambios</button>
</form>
