<?php 
function calculemoyenne($m1, $m2, $m3){
    $moyenne=($m1 + $m2 + $m3)/3;
    return"La moyenne est : $moyenne";
}
$result=calculemoyenne(12, 15, 20);
echo $result
?>