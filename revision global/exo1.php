<?php
$n=readline("entrer les notes de N etudiant(N>0):");
$c=0;
$e=0;
$note = [];

for($i=1; $i<=$n; $i++){
    do{
        $note= readline("entrer la note valide de l'etudiant :");
        if($note<0 || $note>20){
            echo"erreur: veuillez saisir une note comprise entre 0 et 20";
        }
    }while($note<0 || $note>20);


    if($note>=10){
        $c++;
    }else{
        $e++;
    }
}

echo"LES RESULTATS:\n";
echo"Note:". $note."\n" ;
echo"le nombre d'etudiant ayant la moyenne:". $c. "\n";
echo"le nombre d'etudiant n'ayant pas la moyenne:". $c. "\n";
?>