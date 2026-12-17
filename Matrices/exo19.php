<?php

$Etudiants = [];
$Matieres = [];
$Notes = [];
$MoyEtudiants = [];
$MoyMatieres = [];

// Saisir le nombre d'étudiants
echo "Entrez le nombre d'etudiants : ";
$N = (int)readline();
while ($N <= 0) {
    $N = (int)readline( "Erreur ! Entrez un nombre positif : ");
}

// Saisir le nombre de matières
echo "Entrez le nombre de matieres : ";
$M = (int)readline();
while ($M <= 0) {
    echo "Erreur ! Entrez un nombre positif : ";
    $M = (int)readline();
}

// Saisir les noms des étudiants
for ($i = 1; $i <= $N; $i++) {
    echo "Entrez le nom de l'etudiant " . $i . " : ";
    $Etudiants[$i] = readline();
}

// Saisir les noms des matières
for ($j = 1; $j <= $M; $j++) {
    echo "Entrez le nom de la matiere " . $j . " : ";
    $Matieres[$j] = readline();
}

// Remplir la matrice des notes
for ($i = 1; $i <= $N; $i++) {
    for ($j = 1; $j <= $M; $j++) {
        echo "Note de " . $Etudiants[$i] . " en " . $Matieres[$j] . " : ";
        $Notes[$i][$j] = (float)readline();
        while ($Notes[$i][$j] < 0 || $Notes[$i][$j] > 20) {
            echo "Note invalide ! Ressaisir : ";
            $Notes[$i][$j] = (float)readline();
        }
    }
}

// Afficher le tableau général des notes
echo "\n========== TABLEAU GENERAL DES NOTES ==========\n";
echo "Etudiants  ";
for ($j = 1; $j <= $M; $j++) {
    echo $Matieres[$j] . " \t ";
}
echo "\n";

for ($i = 1; $i <= $N; $i++) {
    echo $Etudiants[$i] . " \t ";
    for ($j = 1; $j <= $M; $j++) {
        echo $Notes[$i][$j] . " \t ";
    }
    echo "\n";
}

// Calculer la moyenne de chaque étudiant
echo "\n========== MOYENNES DES ETUDIANTS ==========\n";
for ($i = 1; $i <= $N; $i++) {
    $somme = 0;
    for ($j = 1; $j <= $M; $j++) {
        $somme = $somme + $Notes[$i][$j];
    }
    $moy = $somme / $M;
    $MoyEtudiants[$i] = $moy;
    echo $Etudiants[$i] . " : " . $MoyEtudiants[$i] . "\n";
}

// Calculer la moyenne de chaque matière
echo "\n========== MOYENNES DES MATIERES ==========\n";
for ($j = 1; $j <= $M; $j++) {
    $somme = 0;
    for ($i = 1; $i <= $N; $i++) {
        $somme = $somme + $Notes[$i][$j];
    }
    $moy = $somme / $N;
    $MoyMatieres[$j] = $moy;
    echo $Matieres[$j] . " : " . $MoyMatieres[$j] . "\n";
}

// Afficher les étudiants admis et non admis
echo "\n========== RESULTATS DES ETUDIANTS ==========\n";
for ($i = 1; $i <= $N; $i++) {
    if ($MoyEtudiants[$i] >= 10) {
        echo $Etudiants[$i] . " : ADMIS\n";
    } else {
        echo $Etudiants[$i] . " : NON ADMIS\n";
    }
}

// Identifier le meilleur étudiant
$meilEtud = 1;
$maxMoyEtud = $MoyEtudiants[1];
for ($i = 2; $i <= $N; $i++) {
    if ($MoyEtudiants[$i] > $maxMoyEtud) {
        $maxMoyEtud = $MoyEtudiants[$i];
        $meilEtud = $i;
    }
}
echo "\n========== MEILLEUR ETUDIANT ==========\n";
echo "Nom : " . $Etudiants[$meilEtud] . "\n";
echo "Moyenne : " . $maxMoyEtud . "\n";

// Identifier la matière ayant la meilleure moyenne
$meilMat = 1;
$maxMoyMat = $MoyMatieres[1];
for ($j = 2; $j <= $M; $j++) {
    if ($MoyMatieres[$j] > $maxMoyMat) {
        $maxMoyMat = $MoyMatieres[$j];
        $meilMat = $j;
    }
}
echo "\n========== MEILLEURE MATIERE ==========\n";
echo "Matiere : " . $Matieres[$meilMat] . "\n";
echo "Moyenne : " . $maxMoyMat . "\n";

// Rechercher un étudiant
echo "\nEntrez le nom de l'etudiant a rechercher : ";
$recherche = readline();
$trouve = false;

for ($i = 1; $i <= $N; $i++) {
    if ($Etudiants[$i] == $recherche) {
        $trouve = true;
        echo "\n========== RESULTAT DE LA RECHERCHE ==========\n";
        echo "Etudiant : " . $Etudiants[$i] . "\n";
        for ($j = 1; $j <= $M; $j++) {
            echo $Matieres[$j] . " : " . $Notes[$i][$j] . "\n";
        }
        echo "Moyenne : " . $MoyEtudiants[$i] . "\n";
    }
}

if ($trouve == false) {
    echo "Etudiant introuvable !\n";
}

?>
