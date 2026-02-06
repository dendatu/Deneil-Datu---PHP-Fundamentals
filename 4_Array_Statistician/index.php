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
            font-family: arial;
            text-align: center;
            margin-top: 0;
        }
        p{
            font-family: arial;
            text-align: left;
            font-size: 25px;
        }
        .output{
            background-color: #cbb59b;
            width: 400px;
            margin: auto;
            padding: 20px;
        }
        h2{
            text-align: center; 
            font-family: arial; 
            font-size: 30px;
        }
    </style>
</head>
<body>
    <h1>Array Statistician</h1>
    <p>This program defines an array of 20 random integers. It has a script that finds the Mean, Median, and Mode without using built-in math libraries.</p>
    <?php
        $numbers = [];
        for ($i = 0; $i < 20; $i++) {
            $numbers[] = rand(1, 100);
        }

        // Mean
        function computeMean($numbers){
            $sum = 0;
            $count = count($numbers);
            foreach($numbers as $num){
                $sum += $num;
            }
            return $sum/$count;
        }

        // Median
        // Manual Bubble Sort (for Median)
        function manualSort($numbers){
            $n = count($numbers);
            for($i = 0; $i < $n - 1; $i++){
                for($j = 0; $j < $n - $i - 1; $j++){
                    if($numbers[$j] > $numbers[$j + 1]){
                        $temp = $numbers[$j];
                        $numbers[$j] = $numbers[$j + 1];
                        $numbers[$j + 1] = $temp;
                    }
                }
            }
            return $numbers;
        }
        function findMedian($numbers){
            $numbers = manualSort($numbers);
            $count = count($numbers);

            if ($count % 2 == 0) {
                return ($numbers[$count / 2 - 1] + $numbers[$count / 2]) / 2;
            } else {
                return $numbers[floor($count / 2)];
            }
        }
        
        // Mode
        function getMode($numbers) {
            if (empty($numbers)) {
                return null;
            }

            $frequency = [];
            $mode = $numbers[0];
            $maxCount = 0;

            foreach ($numbers as $num) {
                // Count frequency manually
                if (isset($frequency[$num])) {
                    $frequency[$num]++;
                } else {
                    $frequency[$num] = 1;
                }

                // Track highest frequency and corresponding number
                if ($frequency[$num] > $maxCount) {
                    $maxCount = $frequency[$num];
                    $mode = $num;
                }
            }

            return $mode;
        }

        echo "<p>Numbers: " . implode(", ", $numbers) . "</p>";
        echo "<div class='output'>";
        echo "<h2>RESULTS: </h2>";
        echo "<p>Mean: " . round(computeMean($numbers), 2) . "</p>";
        echo "<p>Median: " . findMedian($numbers) . "</p>";
        echo "<p>Mode: " . getMode($numbers) . "</p>";
        echo "</div>";
    ?>
</body>
</html>