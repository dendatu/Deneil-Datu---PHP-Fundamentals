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
            margin-top: 0;
        }
        h1{
            background-color: #836645;
            padding: 20px 0;
            color: white;
            font-size: 55px;
        }
        form {
            text-align: center;
            margin-top: 20px;
        }
        textarea {
            width: 450px;
            height: 300px;
            background-color: #f2ddc4; 
            font-size: 20px;
        }
        button {
            font-size: 20px;
            padding: 10px 20px;
            margin-top: 10px;
            cursor: pointer;
            background-color: #b28752;
            color: white;
            border: none;
        }
        button:hover{
            background-color: #392d1e;
        }
    </style>
</head>
<body>
    <h1>Vowel, Consonants, and White Space Counter</h1>
    <p>This page counts the number of vowels, consonants, and white space in a given string.</p>
    <form method="post" action="vc_output.php">
        <label for="inputString">Enter a string:</label><br>
        <textarea id="inputString" name="inputString" placeholder="Type paragraph here" required></textarea><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>