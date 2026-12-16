<?php
$valeur="10";
function verifvaleur($valeur){
    echo"type: " .gettype($valeur) . "\n";
    if ($valeur === null || $valeur === "") {
        echo "La valeur n'est pas valide.\n";
    } else {
        echo "La valeur est valide.\n";
    }
    
    echo "\n";
}

verifvaleur($valeur);
?>