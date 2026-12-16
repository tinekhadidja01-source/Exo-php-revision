
<?php

$A = [
    [12, 5, 18],
    [7, 25, 3],
    [14, 9, 20]
];

// Initialisation du maximum et minimum
$max = $A[0][0];
$lmax = 0;
$cmax = 0;

$min = $A[0][0];
$lmin = 0; 
$cmin = 0;


for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {

        if ($A[$i][$j] > $max) {
            $max = $A[$i][$j];
            $lmax = $i;
            $cmax = $j;
        }

        if ($A[$i][$j] < $min) {
            $min = $A[$i][$j];
            $lmin = $i;
            $cmin = $j;
        }

    }
}

// Afficher les résultats
echo "Maximum : " . $max . "\n";
echo "Minimum : " . $min . "\n";

echo "Position du maximum : ligne " . $lmax . ", colonne " . $cmax . "\n";

echo "Position du minimum : ligne " . $lmin . ", colonne " . $cmin;

?>
