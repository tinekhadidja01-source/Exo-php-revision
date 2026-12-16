<?php

$A = [
    [12, 8, 5],
    [4, 15, 9],
    [7, 2, 11]
];

// tous les éléments de A
echo "Tous les elements de la matrice :\n";

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $A[$i][$j] . "\t ";
    }
    echo "\n";
}

// la première ligne
echo "\nPremiere ligne :\n";

for ($j = 0; $j < 3; $j++) {
    echo $A[0][$j] . " ";
}

// la deuxième colonne
echo "\n\nDeuxieme colonne :\n";

for ($i = 0; $i < 3; $i++) {
    echo $A[$i][1] . "\n";
}

// le nombre de lignes et de colonnes
$nbLignes = count($A);
$nbColonnes = count($A[0]);

echo "\nNombre de lignes : " . $nbLignes;
echo "\nNombre de colonnes : " . $nbColonnes;

// l'élément de la troisième ligne et première colonne
echo "\n\nl'élément de la troisième ligne et première colonne A[3][1] : " . $A[2][0] ."\n\n";

?>
