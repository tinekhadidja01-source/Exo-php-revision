<?php
function calculer($a, $b, $op){
    return $op ($a, $b);
}
$result = calculer(8, 4, function($x, $y){
    return "L'addition donne : ". $x + $y;

    // return "la multiplication donne : ". $x * $y;
});
echo $result;
?>
