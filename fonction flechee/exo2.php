<?php
$notes = [10, 12, 15, 18];

$notesM = array_map(
    fn($note) => $note + 2,
    $notes

);

print_r($notesM);
