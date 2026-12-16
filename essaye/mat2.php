<?php
$M = [];

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}

$max= $M[0][0];
$min= $M[0][0];

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 3; $j++) {


        if($M[$i][$j] > $max){
            $max=$M[$i][$j] ; 
        }else if ($M[$i][$j] < $min){
             $min=$M[$i][$j] ;
        }

        echo "\n". $M[$i][$j]  ."\n";
    }
}


echo("Nombre  maximales : ". $max. "\n");
echo("Nombre  minimum : ". $min. "\n");
?>

