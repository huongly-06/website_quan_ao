<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Fashion Store</title>

        <link rel="stylesheet"
            href="<?= htmlspecialchars($baseUrl) ?>/public/css/base.css">

        <link rel="stylesheet"
            href="<?= htmlspecialchars($baseUrl) ?>/public/css/customer.css?v=2">
        <link rel="stylesheet"
            href="<?= htmlspecialchars($baseUrl) ?>/public/css/catalog.css">
</head>

<body>

    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main>

        <?php require $contentView; ?>

    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

</body>

</html>