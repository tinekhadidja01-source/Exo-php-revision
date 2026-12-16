<?php 
function estPair($nombre){
    if($nombre % 2 === 0){
        return true;
    }else{
        return false;
    }
}

var_dump(estPair(2));
var_dump(estPair(5));
var_dump(estPair(10));
var_dump(estPair(0));
var_dump(estPair(-5));
?>