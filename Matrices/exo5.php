
<?php

$A = [];
$nbPair = 0;
$nbImpair = 0;
$sommePair = 0;
$sommeImpair = 0;

// Remplissage de la matrice
for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $A[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}

// Comptage et calcul des sommes
for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 3; $j++) {

        if ($A[$i][$j] % 2 == 0) {
            $nbPair = $nbPair + 1;
            $sommePair = $sommePair + $A[$i][$j];
        } else {
            $nbImpair = $nbImpair + 1;
            $sommeImpair = $sommeImpair + $A[$i][$j];
        }

    }
}

// Afficher les résultats
echo "Nombre de valeurs pairs : " . $nbPair . "\n";
echo "Nombre de valeurs impairs : " . $nbImpair . "\n";

echo "Somme des nombres pairs : " . $sommePair . "\n";
echo "Somme des nombres impairs : " . $sommeImpair;

?>
