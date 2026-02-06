<?php
session_start();

// Protect page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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
        p {
            text-align: center;
            font-size: 20px;
        }
        a {
            width: 10%;
            padding: 10px;
            background-color: #d7ab62;
            color: white;
            border: none;
            cursor: pointer;
            text-align: center;
            display: block;
            margin: auto;
            text-decoration: none;
        }
        a:hover {
            background-color: #634727;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>

<p>This is the dashboard page.</p>

<a href="logout.php">Logout</a>

</body>
</html>
