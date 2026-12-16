
<?php

// matrice A
$A = [
    [1, 2, 3],
    [4, 5, 6]
];

// matrice B (transposée)
$B = [];

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $B[$j][$i] = $A[$i][$j];
    }
}

// Affichage de la matrice B
echo "========Matrice B========\n";

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $B[$i][$j] . "\t";
    }
    echo "\n";
}

// Affichage des dimensions de B
$LB = 3;
$CB = 2;

echo "Nombre de lignes de B : " . $LB . "\n";
echo "Nombre de colonnes de B : " . $CB . "\n";

?>
