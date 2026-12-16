<?php

$A = [
    [1, 2, 3],
    [2, 4, 5],
    [3, 5, 6]
];

$symetrique = true;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($A[$i][$j] != $A[$j][$i]) {
            $symetrique = false;
        }
    }
}

// 3. Afficher un message indiquant le résultat
if ($symetrique == true) {
    echo "La matrice est symétrique \n";
} else {
    echo "La matrice n'est pas symétrique";
}

// 4. Tester également avec une matrice non symétrique
$A = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

$symetrique = true;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($A[$i][$j] != $A[$j][$i]) {
            $symetrique = false;
        }
    }
}

if ($symetrique == true) {
    echo "La matrice est symétrique";
} else {
    echo "La matrice n'est pas symétrique \n";
}

?>