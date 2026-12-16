<?php
$etudiants=[
    [
        "nom"=>"tine",
        "prenom"=>"maman",
        "moyenne"=>15
    ],
    [
        "nom"=>"sow",
        "prenom"=>"ngaina",
        "moyenne"=>18
    ],
    [
        "nom"=>"seck",
        "prenom"=>"zeynab",
        "moyenne"=>10
    ],
];

// foreach($etudiants as $e){
//     echo "Nom: $e[nom] \nPrenom: $e[prenom] \nMoyenne: $e[moyenne] \n\n";
// }

echo "<ul>";
foreach($etudiants as $e){
    echo"<li>";
    echo "Nom: $e[nom]" . "<br>";
    echo "Prenom: $e[prenom] " . "<br>";
    echo "Moyenne: $e[moyenne]" . "<br> <br>";
    echo"</li>";
}
echo "</ul>";
?>