<?php
//Création d'une fonction
function somme(int $a, int $b): int { //apres : type de valeur retournée
    return $a + $b;
}
var_dump( somme(2,3) ); //5

/*
Types possibles :
- int
- float
- string
- bool
- array
- object
- mixed (tout types, à éviter)
Uniquement pour le retour :
- void (rien)
- never (exception ou exit)
*/

//Problème des conversion implicites
/*
function tester(int $ok): int
{
    return $ok;
}
var_dump(tester(true)); // 1
var_dump(tester(false)); // 0
*/

//pour éviter ces libertés, on met en haut du code une phrase :
declare(strict_types= 1);
//maintenant j'ai une erreur dans la console (passe la fonction en commentaire)

//Typage nullable
function conclure(?bool $ok): void {
    $resultat = match ($ok) {
        true => "vrai",
        false => "Faux",
        null => "Peut-être...",
    };
    var_dump($resultat);
}
conclure(true); // Vrai
conclure(null); // Peut-être... Fatal error, null n'est pas un booléen, je rajoute un ? avant le typage pour considérer la possibilité du null

// Unions de types
function reconclure(int|bool|null $ok): void
{
    if ($ok !== null) 
        $ok = (bool) $ok; // Conversion explicite
    $resultat = match ($ok) {
        true => "Vrai",
        false => "Faux",
        null => "Peut-être..."
    };
    var_dump($resultat);
}
reconclure(1); // Vrai
reconclure(0); // faux
reconclure(true); // vrai
reconclure(false); // Vrai
reconclure(null); // Peut-être...

//Valeur(s) par défaut (en dernier)
function resomme(int $a, int $b=0): int //0 valeur par défaut, 1 paramètre facultatif, les paramètres par défaut à la fin
{ 
    return $a + $b;
}
var_dump( resomme(2,3) ); // 5
var_dump( resomme(2) ); //2

//Fonction variadique avec rest parameter (le dernier, transforme une série de valeurs en un tableau)
function moyenne(int ...$notes): float //reste parameter (...) toujours avec le dernier, transforme une série de valeurs en tableau
{
    $total = 0;
    foreach ($notes as $note) {
        $total += $note;  // On comptabilise les notes dans une variable $total, on obtient la somme de toutes les notes
    }
    return $notes ? $total / count($notes) :0; //On vérifie que $notes contient des valeurs sinon on retourne 0 par défaut, si oui on calcule la moyenne
}
var_dump(moyenne(11, 15, 20, 4)); // 12.5

// Variables globales (introduites en dehors d'une fonction)
$a = 1;
$b = 2;
function f(): void
{
    global $a;  //Pour utiliser $a en local
    $a = 10;
    $b = 20;  //Autre $b portant le même nom
    $c = 30;
    var_dump($a, $b,$c); 
}
var_dump($a,$b);  // 1 2
f();                             // 10 20 30
var_dump($a, $b, $c); // 10 2 null (warning) apres l'appel de fonction, $a récupère sa nouvelle valeur

//Récursivité
function facto($n)
{
    return $n ? $n * facto($n - 1): 1;
}
var_dump( facto(5) ); // 120 = 5 * 4 * 3 * 2 * 1

// Expression de fonction
$doubler = function (int $n): int { //Fonction "anonyme" affectée à une variable
    return $n * 2;
};
var_dump($doubler(3)); // 6

// Utiliser une variable du scope enveloppant
$a = 3;
$redoubler = function () use ($a): int {
    return $a * 2;
};
var_dump($redoubler()); // 6

//Lambda (Limitée à une seule ligne de code, accolades interdites, return strictement implicite)
$i = 1;
$tripler = fn (int $n): int => $n * 3 + $i; // Accès automatique aux variables du scope enveloppant
var_dump($tripler(5));  // 16 = 5 * 3 + 1
