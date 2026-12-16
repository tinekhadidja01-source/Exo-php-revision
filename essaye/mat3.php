<?php
$M = [];
$s = 0;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}
echo "========LES MATRICES========\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j]. "\t" ;
        
    }
    echo "\n";
}
echo "\n";
for ($i = 0; $i < 3; $i++) {
    $s = $s + $M[$i][0];
}


echo("la somme est : ". $s. "\n");
?>


