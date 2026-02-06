<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Validator Output</title>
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
        ul{
            font-family: arial;
            font-size: 20px;
            width: 50%;
            margin: auto;
        }
    </style>
</head>
<body>
    <h1>Password Validator</h1>
    <?php
        $password = $_POST['password'];
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter.";
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number.";
        }
        if (!preg_match('/[\W_]/', $password)) {
            $errors[] = "Password must contain at least one special character.";
        }

        if (empty($errors)) {
            echo "<p>Your password \"" .$password. "\" is valid.</p>";
        } else {
            echo "<p>Your password \"" .$password. "\" is invalid for the following reasons:</p>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
        }
    ?>

</body>
</html>