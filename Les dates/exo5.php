<?php 
$date1= strtotime("2026/05/10");
$date2= strtotime("2026/05/18");

$diff= $date2 - $date1;
$j= $diff/(60*60*24);

echo "Le nombre de jours entre eux est: $j jours";
?>