<?php
$file = "messages.json";

// Create file if it doesn't exist
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Read JSON file
$data = json_decode(file_get_contents($file), true);

// Ensure $data is an array
if (!is_array($data)) {
    $data = [];
}

// Reverse order (newest first)
$data = array_reverse($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>JSON Guestbook</title>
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
            width: 400px;
            margin: auto;
        }
        input, textarea {
            width: 100%;
            font-family: Arial, sans-serif;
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
        hr {
            border: 0;
            height: 1px;
            background: #ccc;
            margin: 20px 0;
        }
        h3 {
            text-align: center;
            color: #634727;
            font-size: 35px;
            margin-top: 10px;
            background-color: #e3cba1;
            padding: 10px 0;
            width: 60%;            
            margin-left: auto;
            margin-right: auto;
        }
        strong{
            font-size: 20px;
        }
        .message {
            width: 60%;
            margin: auto;
            padding: 20px;
            border: 1px solid #6e4c2e;
            border-radius: 20px;
            background-color: #ffffff;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<h2>Guestbook</h2>

<form action="submit.php" method="POST">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Message:<br>
    <textarea name="message" required></textarea><br><br>

    <button type="submit">Submit</button>

</form>

<hr>

<h3>Messages</h3>
<?php
if (empty($data)) {
    echo "<div class='message'><p>No messages yet.</p></div>";
} else {
    foreach ($data as $entry) {
        echo "<div class ='message'>";
        echo "<p><strong>" . htmlspecialchars($entry['name']) . "</strong></p>";
        echo "<p>" . htmlspecialchars($entry['message']) . "</p>";
        echo "<small>" . $entry['date'] . "</small>";
        echo "</div>";
    }
}
?>

</body>
</html>
