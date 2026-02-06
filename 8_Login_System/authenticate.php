<?php
session_start();

// Hardcoded users
$users = [
    "admin" => "12345",
    "deneildatu" => "rcc2025",
    "student" => "password"
];

$username = $_POST['username'];
$password = $_POST['password'];

// Validate credentials
if (isset($users[$username]) && $users[$username] === $password) {

    $_SESSION['user'] = $username;

    header("Location: dashboard.php");
    exit();

} else {

    header("Location: index.php?error=1");
    exit();

}
?>
