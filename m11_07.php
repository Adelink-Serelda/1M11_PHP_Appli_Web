<?php
//Syntaxe à crochets
$tab= ['Bob', 'Max', 'Tom', 123];
var_dump($tab[0]); // Bob
var_dump($tab[3]); // 123
var_dump(count($tab)); // 4

//Parcours avec for
for ($i= 0; $i<count($tab); $i++) {
    echo $tab[$i]; // Bob Max Tom 123
}

//Parcours des VALEURS avec foreach
foreach ($tab as $e) {
    echo $e; // Bob Max Tom 123
}

//Parcours des INDEX et des VALEURS avec foreach
foreach ($tab as $i => $e) {
    echo "{$i}:{$e}"; // 0:Bob 1:Max 2:Tom 3:123
}

//Destructuring assignment
[$a, $b] = [1, 2];
var_dump($a, $b); // 1 2
[$a, $b, $c] = [3, 4];
var_dump($a, $b, $c); // 3 4 null (warning)
[$a] = [5, 6];
var_dump($a); //5
[$a, , $b] = [7, 8, 9];
var_dump($a, $b); // 7 9

//Très utile pour permuter 2 valeurs
[$a, $b] = [$b, $a];
var_dump($a, $b); // 9 7

//Tableaux associatifs
$notes = ["Toto" => 12, "Lulu" => 16];
var_dump($notes['Lulu']); // 16
foreach ($notes as $eleve => $note) {
    echo "{$eleve}:{$note}"; // Toto:12 Lulu:16
}

//Multi-dimensions
$tab = [[10, 20, 30], [1, 2]];
var_dump($tab[0][2]); //30
var_dump(count($tab)); // 2
var_dump(count($tab[0])); // 3
var_dump(count($tab[1])); // 2

// Parcours avec for
for ($i = 0; $i < count($tab); $i++) {
    for ($j = 0; $j < count($tab[$i]); $j++) {
        echo $tab[$i][$j]; // 10 20 30 1 2
    }
}

//Parcours avec foreach
foreach ($tab as $t) {
    foreach ($t as $e) {
        echo $e; // 10 20 30 1 2
    }
}