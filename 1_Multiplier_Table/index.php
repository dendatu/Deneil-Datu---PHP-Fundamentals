<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplier Table</title>
    <style>
        h1{
            text-align: center;
            background-color: #836645;
            padding: 20px;
            color: white;
            font-size: 55px;
            font-family: arial;
            margin-top: 0;
        }
        table {
            border: 3px solid black;
            margin-left: auto;
            margin-right: auto;
        }
        td {
            width: 40px;
            height: 40px;
            text-align: center;
            border: 2px solid black;
            font-weight: bold;
        }  
        p{
            text-align: center; 
            font-family: arial;
        } 
    </style>
</head>
<body>
    <h1>10x10 Multiplier Table</h1>
    <p>Below is a 10x10 multiplier table with alternating row colors:</p>
    <?php
        echo "<table border='10' cellpadding='5' cellspacing='0'>";
        for ($i = 1; $i <= 10; $i++) {
            if($i%2==0){
                echo "<tr>";
            } else {
                echo "<tr style='background-color: #cba070;'>";
            }
            for ($j = 1; $j <= 10; $j++) {
                $product = $i * $j;
                echo "<td>$product</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    ?>
</body>
</html>