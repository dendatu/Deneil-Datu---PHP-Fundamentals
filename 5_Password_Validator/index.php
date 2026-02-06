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
        p{
            font-size: 25px;
        }
        form {
            text-align: center;
            margin-top: 20px;
            font-size: 30px;
            background-color: #cbb59b;
            padding: 20px;
            width: 30vw;
            margin: auto;
        }
        input{
            font-size: 15px;
            padding: 5px;
            width: 80%;
        }
        button {
            font-size: 20px;
            padding: 10px 20px;
            cursor: pointer;
            background-color: #392d1e;
            color: white;
            border: none;
        }
    </style>
</head>
<body>
    <h1>Password Validator</h1>
    <p>This form checks if a password meets these criteria: at least 8 characters, contains one uppercase letter, one number, and one special character.</p>
    <form method="post" action="password_validator_output.php">
        <label for="password">Enter your password:</label><br>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Validate Password</button>
    </form>
</body>
</html>