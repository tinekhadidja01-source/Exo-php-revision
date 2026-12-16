<?php
$annee = 2004;

function calculerAge($annee){
    if (!is_int($annee)) {
       echo "Erreur : La valeur doit être un entier (int).\n";
    } else {
        $age = 2026 - $annee;
       echo "Vous avez " . $age . " ans.\n";
    }
}

calculerAge($annee);
?>