<?php
$M = [];
$n_pos = 0;
$n_neg = 0;
$n_paire = 0;

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $M[$i][$j] = (int) readline("Entrer le nombre  [" . $i . "][" . $j . "] :");
    }
}

$max= $M[0][0];
$min= $M[0][0];

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        if ($M[$i][$j] > 0) {
            $n_pos++;
        } else if ($M[$i][$j] < 0) {
            $n_neg++;
        }

        if ($M[$i][$j] % 2 === 0) {
            $n_paire++;
        }

        if($M[$i][$j] > $max){
            $max=$M[$i][$j] ; 
        }else if ($M[$i][$j] < $min){
             $max=$M[$i][$j] ;
        }

        echo ($M[$i][$j]) ."\t";
        
    }
}


echo("\nNombre positifs :". $n_pos. "\n");
echo("Nombre negatifs :". $n_neg. "\n");
echo("Nombre paire:". $n_paire. "\n");
echo("Nombre  maximales:". $min. "\n");
echo("Nombre  minimum:". $max. "\n");
?>
