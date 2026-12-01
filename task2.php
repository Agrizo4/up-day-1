<?php

$countFizz = 0;
for ($i = 1; $i <= 30; $i++) {
    if($i % 3 === 0 && $i % 5 === 0) {
        echo "FizzBuzz \n";
        continue;
    }elseif($i % 3 === 0) {
        echo "Fizz (нечетное, т.к. $i) \n";
        $countFizz++;
        continue;
    } elseif ($i % 5 === 0) {
        echo "Buzz \n";
        continue;
    }
    echo $i % 2 == 0 ? "(четное) \n" : "(нечетное) \n";
}

echo "Всего fizz = $countFizz";