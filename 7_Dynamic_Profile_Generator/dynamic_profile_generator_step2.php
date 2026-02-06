<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: step1.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Step 2 - Education</title>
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
        input, select {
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

<h2>Step 2: Education</h2>

<form action="dynamic_profile_generator_idcard.php" method="POST">

    <!-- Passing Step 1 Data -->
    <input type="hidden" name="fullname" value="<?php echo $_POST['fullname']; ?>">
    <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>">
    <input type="hidden" name="gender" value="<?php echo $_POST['gender']; ?>">
    <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">

    School Name:<br>
    <input type="text" name="school" required><br><br>

    Course / Program:<br>
    <input type="text" name="course" required><br><br>

    Year Level:<br>
    <input type="text" name="year" required><br><br>

    <button type="submit">Generate ID Card</button>

</form>

</body>
</html>
