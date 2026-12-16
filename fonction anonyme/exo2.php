<?php 
$notes = [16,18,10];

$notesDoublees = array_map(function ($note) {
return $note * 3;
}, $notes);

print_r($notesDoublees);
?>