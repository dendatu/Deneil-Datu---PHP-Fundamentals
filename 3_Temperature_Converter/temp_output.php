<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1{
            background-color: #836645;
            padding: 20px 0;
            color: white;
            font-size: 55px;
            text-align: center;
            font-family: arial;
            margin-top: 0;
        }
        p{
            font-family: arial;
            text-align: center;
            font-size: 25px;
        }
        .output{
            background-color: #cbb59b;
            width: 300px;
            margin: auto;
            padding: 20px;
        }
        .output p{
            font-size: 30px;
        }
    </style>
</head>
<body>
    <h1>Temperature Converter</h1>
    <?php
        $celsius = $_POST['celsius'];
        $unit = $_POST['unit'];
        switch ($unit) {
            case "Fahrenheit":
                $converted = ($celsius * 9/5) + 32;
                $unit_symbol = "°F";
                break;
            case "Kelvin":
                $converted = $celsius + 273.15;
                $unit_symbol = "K";
                break;
            default:
                $converted = null;
                $unit_symbol = "";
        }
        echo "<p> Input: " . $celsius . " °C</p>";
        echo "<div class='output'><p> Converted Temperature: <br><strong>" . round($converted, 2) . " " . $unit_symbol . "</strong></p></div>";    
    ?>
</body>
</html>