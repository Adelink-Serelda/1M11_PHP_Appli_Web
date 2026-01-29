<?php
//Opérateur d'affectation
$n = 5;
var_dump($n); //5
//Concatenation
var_dump("Bon" . "jour"); //Bonjour
//Opérateurs arithmétiques
var_dump(1 + 3 * 4 - 6 / 2); //10  Priorités naturelles
var_dump(1 + (3 * 4) - (6 / 2)); //10  équivalent
var_dump(123 % 5); //3  Modulo le reste d'une division entière
var_dump(2 ** 3); // 8  exponentiel
//Opérateurs combinés
$n +=2; //$n = $n + 2
var_dump($n); // 7
//Incrémentation, décrémentation
$n++; //$n += 1
var_dump($n); // 8
$n--; // $n -= 1
var_dump($n); // 7
//Post / pré-incrémentation / décrémentation
$a = 1;
$b = $a++; //d'abord $b prend la valeur de $a ensuite $a est incrémenté
var_dump($a, $b); // 2 1
$b=++$a; //d'abord $a est incrémenté et ensuite la valeur est attribuée à $b
var_dump($a, $b); // 3 3
//Exemple
var_dump($a++ - $b-- + ++$a + $b++); // 7
//             3     - 3    + 5    +  2
var_dump($a, $b); // 5 3 // $b a été incrémenté après le calcul précédent
//Opérateurs de comparaison (résultat booléen)
// égalité simple
var_dump(3 == "3"); // true 
// égalité stricte RECOMMANDE !!
var_dump(3 === "3"); // false , maintenant il prend en compte le type
var_dump(3 === 2 + 1); // true
// non égalité simple
var_dump(3 != "3"); // false
// non égalité stricte RECOMMANDE !!
var_dump(3 !== "3"); // true
// Inférieur / Supérieur
var_dump(3 < 2 + 1); // false
var_dump(3 >= 2 + 1); // true
//Opérateur de tri (spaceship operator)
var_dump(2 <=> 3); // -1  ordre croissant
var_dump(3 <=> 2); // 1  ordre décroissant
var_dump(2 <=> 2); // 0   égalité
//Opérateurs logiques (entre booléens)
var_dump(2 < 3 && 3 > 4); // false (ET)
var_dump(2 < 3 || 3 > 4); // true (OU inclusif)
var_dump(2 < 3 xor 3 < 4); // false (OU exclusif)
var_dump(!(2<3)); // false (NON)
//Conversions implicites
var_dump("3" + "5" + true + false); // 9  conversion automatique de "3" et "5" en 3 et 5, true en 1 et false en 0 DANGEREUX
var_dump("2bis" * 3); // 6  avec warning
//Conversions explicites
$x = 9.99;
$n = (int)$x;
var_dump($n); //int 9
//résultats des conversions implicites de la ligne 53
var_dump((int)true); // 1
var_dump((int)false); // 0
