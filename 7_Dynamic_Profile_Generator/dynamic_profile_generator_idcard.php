<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: step1.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Digital ID Card</title>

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
        .card {
            width: 320px;
            border: 2px solid black;
            padding: 20px;
            border-radius: 10px;
            font-family: Arial;
            background-color: #f0d1ae;
            margin-right: auto;
            margin-left: auto;
        }

        h3 {
            text-align: center;
        }
    </style>

</head>
<body>

<h2>Digital ID Card</h2>

<div class="card">

    <h3>STUDENT PROFILE</h3>

    <p><strong>Name:</strong> <?php echo $_POST['fullname']; ?></p>
    <p><strong>Age:</strong> <?php echo $_POST['age']; ?></p>
    <p><strong>Gender:</strong> <?php echo $_POST['gender']; ?></p>
    <p><strong>Email:</strong> <?php echo $_POST['email']; ?></p>

    <hr>

    <p><strong>School:</strong> <?php echo $_POST['school']; ?></p>
    <p><strong>Course:</strong> <?php echo $_POST['course']; ?></p>
    <p><strong>Year Level:</strong> <?php echo $_POST['year']; ?></p>

</div>

<br>
<a href="index.php" style="display: block; text-align: center; margin-top: 20px; background-color: #836645; color: white; padding: 10px; border-radius: 5px; width: 200px; margin-left: auto; margin-right: auto;">Create Another Profile</a>

</body>
</html>
