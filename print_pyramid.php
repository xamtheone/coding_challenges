<?php

$n = 5;

for ($i = 0; $i < $n; $i++) {
    echo str_repeat(' ', $n - $i - 1) . str_repeat('#', $i * 2 + 1) . "\n";
}