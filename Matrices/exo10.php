
<?php

// Déclaration de la matrice
$M = [];

$trouve = false;

// 1. Remplir la matrice
for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        echo "Entrer M[" . ($i + 1) . "][" . ($j + 1) . "] : ";
        $M[$i][$j] = (int) readline();
    }
}


echo "Entrer la valeur à rechercher : ";
$valeur = (int) readline();


for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($M[$i][$j] == $valeur) {
            $trouve = true;
        }
    }
}


if ($trouve == true) {

    echo "La valeur existe dans la matrice\n";


    for ($i = 0; $i < 4; $i++) {
        for ($j = 0; $j < 4; $j++) {
            if ($M[$i][$j] == $valeur) {
                echo "Position : ligne " . ($i + 1) . ", colonne " . ($j + 1) . "\n";
            }
        }
    }

} else {
    echo "La valeur n'existe pas dans la matrice\n";
}

?>
