
<?php

$A = [];

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $A[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}

// Afficher la matrice
echo "\nMatrice A :\n";

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $A[$i][$j] . "\t ";
    }
    echo "\n";
}

// Afficher le nombre total d'éléments
$nbElements = 3 * 3;

echo "\nNombre total d'elements : " . $nbElements;

?>
