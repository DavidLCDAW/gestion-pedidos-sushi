<?php require __DIR__ . '/header.php';
$vista = $vista ?? "";
?>

<main class="container py-4">
    <?php require BASE_PATH . "/vista/{$vista}/index.php"; ?>
</main>

<?php require __DIR__ . '/footer.php'; ?>