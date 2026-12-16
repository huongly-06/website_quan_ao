<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Fashion Store</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: white;
            padding: 25px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 1px solid #ddd;
        }

        .logo {
            color: #222;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 3px;
            text-decoration: none;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        nav a {
            color: #222;
            text-decoration: none;
        }

        nav a:hover {
            color: #1668b9;
        }

        main {
            flex: 1;
        }

        .banner {
            background: #222;
            color: white;
            text-align: center;
            padding: 110px 20px;
        }

        .banner h1 {
            font-size: 45px;
            margin: 0 0 20px;
        }

        .footer {
            background: #222;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 30px;
        }
        .home-section {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .home-section h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .category-list {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .category-item {
            padding: 12px 22px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            color: #222;
            text-decoration: none;
        }

        .category-item:hover {
            background: #222;
            color: white;
        }

        .product-grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .product-card h3 {
            font-size: 16px;
        }

        .product-image {
            width: 100%;
            height: 280px;
            object-fit: contain;
            background: #f8f8f8;
        }

        .product-placeholder {
            height: 250px;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #888;
        }

        .price {
            color: #c62828;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <main>

        <?php require $contentView; ?>

    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

</body>

</html>