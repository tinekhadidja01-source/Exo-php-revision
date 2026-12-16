
<?php

$A = [
    [2, 5, 3],
    [4, 1, 6],
    [7, 8, 2]
];

$somme = 0;

// Calculer la somme des éléments
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $somme = $somme + $A[$i][$j];
    }
}

// Calculer la moyenne
$moyenne = $somme / 9;

// Afficher les résultats
echo "La somme est : " . $somme . "\n";
echo "La moyenne est : " . $moyenne;

?>
