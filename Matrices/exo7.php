<?php

$M = [
    [2, 4, 6, 8],
    [1, 3, 5, 7],
    [10, 20, 30, 40]
];

$maxs = 0;
$CMax = 0;

echo "\n==============RESULTAT==============";

for ($j = 0; $j < 4; $j++) {

    $s = 0;

    for ($i = 0; $i < 3; $i++) {
        $s += $M[$i][$j];
    }

    echo "\nSomme de la colonne  :" . $j . " = " . $s . "\n";

    if ($s > $maxs) {
        $maxs= $s;
        $CMax = $j ;
    }

    $moy= $s / 3;

    echo "Moyenne de la colonne " . $j . " = " .round( $moy, 3) . "\n";
}

echo "\nLa colonne ayant la plus grande somme est : " . $CMax;

?>
