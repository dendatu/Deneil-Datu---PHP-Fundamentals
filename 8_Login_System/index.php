<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
            background-color: #836645;
            color: white;
            font-size: 50px;
            padding: 15px 0;
            margin-top: 0;
        }
        form {
            width: 300px;
            margin: auto;
        }
        input{
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #d7ab62;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #634727;
        }
    </style>
</head>
<body>

<h2>Login Page</h2>

<form action="authenticate.php" method="POST">

    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>

</form>

<?php
// Display error message if exists
if (isset($_GET['error'])) {
    echo "<p style='color:red; text-align: center;'>Invalid Username or Password</p>";
}
?>

</body>
</html>
