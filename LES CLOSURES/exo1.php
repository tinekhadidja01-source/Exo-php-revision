<?php
$messages ="Bonjour Monsieur";

$affichage = function() use ($messages){
    echo $messages;
};
$affichage();
?>

