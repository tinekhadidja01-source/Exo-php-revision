<?php

$A = [
    [9, 2, 7],
    [4, 1, 8],
    [6, 3, 5]
];
$B = [];

$T = [];

// Extraire tous les éléments dans un tableau à une dimension
$k = 0;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $T[$k] = $A[$i][$j];
        $k++;
    }
}

// Trier les éléments par ordre croissant avec le tri à bulles
for ($i = 0; $i < 8; $i++) {
    for ($j = 0; $j < 8 - $i; $j++) {
        if ($T[$j] > $T[$j + 1]) {
            $temp = $T[$j];
            $T[$j] = $T[$j + 1];
            $T[$j + 1] = $temp;
        }
    }
}


$k = 0;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $B[$i][$j] = $T[$k];
        $k++;
    }
}

// Afficher la nouvelle matrice
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $B[$i][$j] . " ";
    }
    echo "\n";
}

?>