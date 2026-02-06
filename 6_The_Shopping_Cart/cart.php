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
    <title>Your Cart</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            background-color: #af874c;
            color: white;
            padding: 15px 0;
            font-size: 40px;
            margin-top: 0;
        }
        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #c09b6b;
        }
        a {
            text-align: center;
            background-color: #695432;
            color: white;
            border: none;
            margin-right: auto;
            margin-left: auto;
            text-decoration: none;
            display: block;
            width: 100px;
            padding: 10px 15px;
            border-radius: 6px;
        }
    </style>
</head>
    <body>

        <h2>Your Shopping Cart</h2>

        <?php
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<p style='text-align: center; font-size: 25px;'>Cart is empty.</p>";
        } else {
            $total = 0;
        ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            <?php
            foreach ($_SESSION['cart'] as $id => $qty) {
                $name = $products[$id]['name'];
                $price = $products[$id]['price'];
                $subtotal = $price * $qty;
                $total += $subtotal;
            ?>

            <tr>
                <td><?php echo $name; ?></td>
                <td>₱<?php echo $price; ?></td>
                <td><?php echo $qty; ?></td>
                <td>₱<?php echo $subtotal; ?></td>
            </tr>

            <?php } ?>

            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>₱<?php echo $total; ?></strong></td>
            </tr>
        </table>

        <br>
        <a href="clear_cart.php">Clear Cart</a>

        <?php } ?>

        <br><br>
        <a href="index.php">Back to Catalog</a>

    </body>
</html>
