<?php
$V = [];

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $V[$i][$j] = (int)readline("Saisir les ventes du produit " . ($i + 1) . " pour le jour " . ($j + 1) . " : ");
        echo("\n");
    }
}

$totprod = [];
for ($i = 0; $i < 2; $i++) {
    $totprod[$i] = 0;
    for ($j = 0; $j < 3; $j++) {
        $totprod[$i] += $V[$i][$j];
    }
    echo "Total vendu pour le produit " . ($i + 1) . " : " . $totprod[$i] . "\n\n";
}

$totjour = [];
$somtot = 0;
for ($j = 0; $j < 3; $j++) {
    $totjour[$j] = 0;
    for ($i = 0; $i < 2; $i++) {
        $totjour[$j] += $V[$i][$j];
    }
    $somtot += $totjour[$j];
    echo "Total des ventes du jour " . ($j + 1) . " : " . $totjour[$j] . "\n\n";
}

$maxprod = $totprod[0];
$prodplusvend = 1;
for ($i = 1; $i < 2; $i++) {
    if ($totprod[$i] > $maxprod) {
        $maxprod = $totprod[$i];
        $prodplusvend = $i + 1;
    }
}
echo "Le produit le plus vendu est le produit $maxprod[$prodplusvend] avec  \n";

$maxJour = $totjour[0];
$jourplusvend = 1;
for ($j = 1; $j < 3; $j++) {
    if ($totjour[$j] > $maxJour) {
        $maxJour = $totjour[$j];
        $jourplusvend = $j + 1;
    }
}
echo "Le jour ayant enregistré le plus de ventes est le jour $jourplusvend avec $maxJour unités.\n";

$moyquotidienne = $somtot / 3;
echo "La moyenne des ventes quotidiennes est : $moyquotidienne\n";

echo "Produits dont les ventes totales sont inférieures à 10 unités :\n";
for ($i = 0; $i < 2; $i++) {
    if ($totprod[$i] < 10) {
        echo "Produit " . ($i + 1) . " (" . $totprod[$i] . " unités)\n";
    }
}
?>