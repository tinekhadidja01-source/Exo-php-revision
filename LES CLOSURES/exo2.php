<?php
$compteur = 0;

$incrementer = function () use (&$compteur) {
$compteur++;
// echo $compteur;
};
$incrementer();
$incrementer();

echo $compteur; // 0

?>