<?php
session_start();

$products = [
    1 => ["name" => "Laptop", "price" => 45000],
    2 => ["name" => "Headset", "price" => 1500],
    3 => ["name" => "Gaming Mouse", "price" => 800],
    4 => ["name" => "Keyboard", "price" => 1200]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Catalog</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f2ed;
        }

        /* Header / Navbar */
        .header {
            background-color: #af874c;
            color: white;
            padding: 18px;
            font-size: 40px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1px;
        }

        /* Top Action Bar */
        .top-bar {
            background-color: #f5f2ed;
            padding: 30px;
            text-align: center;
        }

        .cart-btn {
            background-color: #695432;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: 0.3s;
        }

        .cart-btn:hover {
            background-color: #44331c;
        }

        /* Product Container */
        .product-container {
            width: 85%;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        /* Product Card */
        .product-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.2);
        }

        .product-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #695432;
        }

        .product-price {
            font-size: 18px;
            margin-bottom: 15px;
            color: #af874c;
            font-weight: bold;
        }

        /* Buttons */
        button {
            background-color: #695432;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background-color: #44331c;
        }
    </style>
</head>

<body>

<div class="header">
    Product Catalog
</div>

<div class="top-bar">
    <a class="cart-btn" href="cart.php">🛒 View Cart</a>
</div>

<div class="product-container">

    <?php foreach ($products as $id => $product) { ?>
        <div class="product-card">

            <div class="product-name">
                <?php echo $product["name"]; ?>
            </div>

            <div class="product-price">
                ₱<?php echo number_format($product["price"]); ?>
            </div>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <button type="submit">Add to Cart</button>
            </form>

        </div>
    <?php } ?>

</div>

</body>
</html>
