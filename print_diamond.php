<?php

$n = 5;

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $left = $j == abs(intdiv($n, 2) - $i);
        $right = $j == $n - 1 - abs(-intdiv($n, 2) + $i);

        if ($left || $right) {
            echo '#';
            if ($right) break;
        }
        else {
            echo ' ';
        }
    }

    echo "\n";
}