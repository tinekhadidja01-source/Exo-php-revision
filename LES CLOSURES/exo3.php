<?php
function createAdditionneur($x) {
return function ($y) use ($x) {
return $x + $y;

};

};

$double = createAdditionneur(2);
$triple = createAdditionneur(3);
$quadriple = createAdditionneur(4);

echo $double(5). "\n"; // 7
echo $triple(5) . "\n"; // 8
echo $quadriple(9) . "\n"; // 13
?>