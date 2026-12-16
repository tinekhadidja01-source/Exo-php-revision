<?php

$temp = [];

for ($i = 0; $i < 7; $i++) {
    for ($j = 0; $j < 4; $j++) {
        $temp[$i][$j] = (float)readline("Saisir la température de la ville " . ($i + 1) . " au jour " . ($j + 1) . " : ");
    }
}

$moyVille = [];

for ($i = 0; $i < 7; $i++) {
    $somme = 0;
    for ($j = 0; $j < 4; $j++) {
        $somme += $temp[$i][$j];
    }
    $moyVille[$i] = $somme / 4;
    echo "Température moyenne de la ville " . ($i + 1) . " : " . $moyVille[$i] . "\n";
}

$tempMax = $temp[0][0];

for ($i = 0; $i < 7; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($temp[$i][$j] > $tempMax) {
            $tempMax = $temp[$i][$j];
        }
    }
}
echo "Température maximale : " . $tempMax . "\n";

$tempMin = $temp[0][0];
for ($i = 0; $i < 7; $i++) {
    for ($j = 0; $j < 4; $j++) {
        if ($temp[$i][$j] < $tempMin) {
            $tempMin = $temp[$i][$j];
        }
    }
}
echo "Température minimale : " . $tempMin . "\n";

$moyJour = [];
for ($j = 0; $j < 4; $j++) {
    $somme = 0;
    for ($i = 0; $i < 7; $i++) {
        $somme += $temp[$i][$j];
    }
    $moyJour[$j] = $somme / 7;
}

$maxMoyJour = $moyJour[0];
$JourPlusChaud = 0;
for ($j = 1; $j < 4; $j++) {
    if ($moyJour[$j] > $maxMoyJour) {
        $maxMoyJour = $moyJour[$j];
        $JourPlusChaud = $j;
    }
}
echo "Le jour le plus chaud est le jour " . ($JourPlusChaud + 1) . " (moyenne : " . $maxMoyJour . ")\n";

$maxMoyVille = $moyVille[0];
$VillPluseChaude = 0;
for ($i = 1; $i < 7; $i++) {
    if ($moyVille[$i] > $maxMoyVille) {
        $maxMoyVille = $moyVille[$i];
        $VillPluseChaude = $i;
    }
}
echo "La ville ayant la température moyenne la plus élevée est la ville " . ($VillPluseChaude + 1) . " (moyenne : " . $maxMoyVille . ")\n";
