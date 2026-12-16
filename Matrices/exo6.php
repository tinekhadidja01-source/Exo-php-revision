<?php

$M = [
    [2, 4, 6, 8],
    [1, 3, 5, 7],
    [10, 20, 30, 40]
];

$maxSomme = 0;
$ligneMax = 0;

// Parcours des lignes
for ($i = 0; $i < 3; $i++) {

    $somme = 0;

    // Calcul de la somme de chaque ligne
    for ($j = 0; $j < 4; $j++) {
        $somme += $M[$i][$j];
    }

    echo "\nSomme de la ligne " . $i  . " = " . $somme ;

    // Recherche de la ligne ayant plus grande somme
    if ($somme > $maxSomme) {
        $maxSomme = $somme;
        $ligneMax = $i ;
    }
}

// Affichage des résultats
echo "\nLa ligne ayant la plus grande somme est : " . $ligneMax ."\n";

?>
