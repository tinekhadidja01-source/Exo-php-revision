<?php 
// definission de mon fuseau horaire
date_default_timezone_set('Africa/Dakar');
// date d'hier
// $date= strtotime("-1 days");

// date de demain
$date= strtotime("+1 day");

// date dans 7jours
// $date= strtotime("+7 days");

echo date("d/m/Y", $date);
?>