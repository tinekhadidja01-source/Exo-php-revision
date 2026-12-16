<?php

$A = [
    [2, 4],
    [3, 5]
];
$B =[];

echo "Saisir un nombre K : ";
$K = (int) readline();


for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $B[$i][$j] = $A[$i][$j] * $K;
    }
}

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $B[$i][$j] . "\t ";
    }
    echo "\n";
}

?>