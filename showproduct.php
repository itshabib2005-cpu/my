<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            text-align: center;
        }

        h1 {
            margin-top: 20px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .product {
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
            background: #fff;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }

        .product img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .item {
            padding: 10px;
            text-align: left;
        }

        .item h3 {
            margin: 5px 0;
            font-size: 20px;
            color: #222;
        }

        .item h4, .item h5 {
            margin: 3px 0;
            font-weight: normal;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>Our Products</h1>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $db = "ecommerce";

    $conn = new mysqli($servername, $username, $password, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $fetchData = "SELECT * FROM product";
    $fetchResult = $conn->query($fetchData);

    if (!$fetchResult) {
        die("Query Failed: " . $conn->error);
    }
    ?>

    <div class="container">
        <?php while ($product = $fetchResult->fetch_assoc()) { ?>
            <div class="product">
                <img src="./uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['productname']; ?>">
                <div class="item">
                    <h3><?php echo $product['productname']; ?></h3>
                    <h4>Price: <?php echo $product['productprice']; ?>/-</h4>
                    <h5>Description: <?php echo $product['pdescription']; ?></h5>
                </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>
