<?php 
$b="Bonjour";
function test(){
    global $b;
    echo $b;
}
test();
?>