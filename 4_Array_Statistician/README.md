This program auto-generates 20 random numbers contained within an array. If you wish to test the program using your predefined array of integers, you may do so. Just replace this lines of code:

$numbers = [];
        for ($i = 0; $i < 20; $i++) {
            $numbers[] = rand(1, 100);
        }

with this:

$numbers = array(20, 20, 20, 40, 40);

You may add as many integers as you wish and in any order.