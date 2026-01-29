<?php
//Structure if/else
$n = 2;
if ($n === 2 ) { // unique if
    var_dump("n vaut 2");
}
elseif ($n === 3) {  // autant de elseif que nécessaire
    var_dump("n vaut 3");
}
else {   //zéro ou un seul else
    var_dump("n ne vaut ni 2 ni 3");
}
//Structure switch/case (comparaison simple)
$n = 2;
switch ($n) {
    case 2 :
        var_dump("n vaut 2");
        break;
    case 3:
        var_dump("n vaut 3");
        break;
    default : 
        var_dump("n ne vaut ni 2 ni 3");
}
//Expression match (comparaison stricte)
$n = 2;
$reponse = match ($n) {
    2=> "n vaut 2",
    3=> "n vaut 3",
    default => "n ne vaut ni 2 ni 3"
};
var_dump($reponse);

//Opérateur ternaire classique
$n = 3;
$resultat = $n === 2 ?"n vaut 2":"n ne vaut pas 2"; //if/esle compact
var_dump($resultat);

//Opérateur ternaire compact
$resultat = $n ?: 2; //Valeur par défaut si $n false (ou équivalent)
var_dump($resultat);

//Null coalescing operator
$resultat = $n ?? 2; //Valeur par défaut si $n indéfini ou null
var_dump($resultat);

//Equivalence
if (isset($n)) //isset($var) vrai si $var définie et non null
    $resultat = $n;
else
    $resultat = 2;