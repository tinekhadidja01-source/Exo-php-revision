<?php

$A = [
    [1, 2],
    [3, 4]
];

$B = [
    [5, 6],
    [7, 8]
];

$C = [];

// Calcul de la somme
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $C[$i][$j] = $A[$i][$j] + $B[$i][$j];
    }
}


for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $C[$i][$j] . "\t ";
    }
    echo "\n";
}

?>