<?php
$M = [];
$L = [];
$C = [];

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}
echo "========LES MATRICES========\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j] . "\t";
    }
    echo "\n";
}
// Pour les lignes
$sL = 0;
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {

        $sL = $sL + $M[$i][$j];
    }
    $L[0] = $sL;
}
// Pour les colones
echo "\n";
$sC = 0;
for ($j = 0; $j < 3; $j++) {
    for ($i = 0; $i < 3; $i++) {
        $sC = $sC + $M[$i][$j];
    }
    $C[0] = $sC;
}
echo "\n";




echo ("la somme L1 est : " . $sL . "\n");
echo ("la somme C1 est : " . $sC . "\n");

echo "========Tableau des sommes des lignes========\n";
for ($i = 0; $i < 3; $i++) {
    echo $L[$i] . "\t";
}
echo "\n";

echo "========Tableau des sommes colone========\n";
for ($j = 0; $j < 3; $j++) {
    echo $C[$j] . "\t";
}
echo "\n";
?>
