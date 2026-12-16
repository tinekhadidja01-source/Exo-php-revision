<?php
$etudiant = [
    "prenom" => "Khadidja",
    "nom"    => "Tine",
    "age"    => 22,
    "ville"  => "Dakar"
];
foreach ($etudiant as $e => $valeur) {
    echo $e . " : " . $valeur . "\n";
}
?>