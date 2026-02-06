<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h1, p, form{
            text-align: center;
            font-family: arial;
        }
        h1{
            background-color: #836645;
            padding: 20px 0;
            color: white;
            font-size: 55px;
            margin-top: 0;
        }
        form {
            text-align: center;
            margin-top: 20px;
            font-size: 30px;
            background-color: #c4a484;
            padding: 20px;
            width: 50vw;
            margin-left: auto;
            margin-right: auto;
        }
        button {
            font-size: 20px;
            padding: 10px 20px;
            margin-top: 10px;
            cursor: pointer;
            background-color: #392d1e;
            color: white;
            border: none;
        }
        select{
            font-size: 20px;
            padding: 5px;
            margin-top: 10px;
        }
        input{
            font-size: 20px;
            padding: 5px;
            margin-top: 10px;
            width: 200px;
        }
    </style>
</head>
<body>
    <h1>Temperature Converter</h1>
    <form method="post" action="temp_output.php">
        <label for="celsius">Enter temperature in Celsius:</label><br>
        <input type="number" id="celsius" name="celsius" step="0.01" placeholder="Type here" required><br><br>
        <label for="unit">Convert to:</label><br>
        <select name="unit" required>
            <option value="Fahrenheit">Fahrenheit</option>
            <option value="Kelvin">Kelvin</option>
        </select>
            <br><br>
        <button type="submit">Convert</button>
    </form>
</body>
</html>