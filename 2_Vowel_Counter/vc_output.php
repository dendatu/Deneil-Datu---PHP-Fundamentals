<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        .output{
            background-color: #f2ddc4; 
            width: 300px;
            margin: auto;
            padding: 20px;
        }
        #input{
            font-family: arial;
            font-size: 20px;
            text-align: center;
            margin-bottom: 33px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <h1>Vowel, Consonants, and White Space Counter</h1>
    <?php
        $input = $_POST['inputString'];
        $vowels_ctr = 0;
        $consonants_ctr = 0;
        $whitespace_ctr = 0;

        for ($i = 0; $i < strlen($input); $i++) {
            $char = strtolower($input[$i]);
            if (in_array($char, ['a', 'e', 'i', 'o', 'u'])) {
                $vowels_ctr++;
            } elseif ($char == ' ') {
                $whitespace_ctr++;
            } else {
                $consonants_ctr++;
            }
        }
        echo "<p id='input' style='padding: 0 350px; text-align: center;'><strong>Input:</strong> " . $input . "</p>";
        echo "<div class=output><p style='font-weight: bold; font-size: 35px;'>RESULTS:</p>";
        echo "<p>Vowels: <br>" . $vowels_ctr . "</p>";
        echo "<p>Consonants: <br>" . $consonants_ctr . "</p>";
        echo "<p>White Spaces: <br>" . $whitespace_ctr . "</p>";
        echo "</div";
    ?>
</body>
</html>