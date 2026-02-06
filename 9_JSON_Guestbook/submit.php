<?php

$file = "messages.json";

// Get form data safely
$name = htmlspecialchars($_POST['name']);
$message = htmlspecialchars($_POST['message']);

// Read existing data
$data = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
}

// Create new entry
$newEntry = [
    "name" => $name,
    "message" => $message,
    "date" => date("F d, Y h:i A")
];

// Add entry to array
$data[] = $newEntry;

// Save back to JSON file
file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// Redirect back
header("Location: index.php");
exit();
?>
