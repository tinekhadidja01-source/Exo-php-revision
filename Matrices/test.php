
<?php
$M = [];
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $note = (float) readline("Entrer une note  [" . $i . "][" . $j . "] :");

        while ($note < 0  || $note > 20) {
            $note = (float) readline("ERROR : Veuillez resaisir une note : ");
        }
        $M[$i][$j] = $note;
    }
}

for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $M[$i][$j] . "\t";
    }
    echo "\n";
}

for ($i = 0; $i < 5; $i++) {
    $Snote = 0;
    for ($j = 0; $j < 3; $j++) {
        $Snote += $M[$i][$j];
    }
    $metud[$i] = $Snote / 3;
    echo "La moyenne de l'etudiant [" . $i . "] est :$metud[$i]  \n";
}

for ($j = 0; $j < 3; $j++) {
    $Smat = 0;
    for ($i = 0; $i < 5; $i++) {
        $Smat += $M[$i][$j];
    }
    $moymat = $Smat / 5;
    echo "La moyenne de la matiere [" . $j . "][" . $i . "] est :$moymat \n";
}

$notemax = $M[0][0];
for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($notemax < $M[$i][$j] ) {
            $notemax = $M[$i][$j];
            
        }
    }
}
echo"La meilleur note est : $notemax ";

$mel_moy = $metud[0];
$idmetud = 0;

for ($i = 0; $i < 5; $i++) {
    if ($metud[$i] > $mel_moy) {
        $mel_moy = $metud[$i];
        $idmetud = $i;
    }
}
echo "L'etudiant ayant la meilleure moyenne est l'Etudiant " . ($idmetud + 1) . " avec " . round($mel_moy, 2) . "\n";


?>