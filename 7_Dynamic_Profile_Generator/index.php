<!DOCTYPE html>
<html>
<head>
    <title>Step 1 - Personal Information</title>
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

<h2>Step 1: Personal Information</h2>

<form action="dynamic_profile_generator_step2.php" method="POST">

    Full Name:<br>
    <input type="text" name="fullname" required><br><br>

    Age:<br>
    <input type="number" name="age" required><br><br>

    Gender:<br>
    <select name="gender" required>
        <option value="">Select</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
    </select><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    <button type="submit">Next</button>

</form>

</body>
</html>
