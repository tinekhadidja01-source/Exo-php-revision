<?php
$notes=[10, 17, 12, 25];
    echo" il y'a ".count($notes). " notes et ";
    // verifier si le nombre 12 existe
    if(in_array(9, $notes)){
        echo "le nombre 12 existe";
    }else{
        echo"il nombre 12 n'existe pas";
    }
?>