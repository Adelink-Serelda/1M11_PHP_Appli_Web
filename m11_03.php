<?php
//Variables en camelCase (case sensitive) précédées d'un $
$tauxDeMarge = 1.2;
// Fonction variadique var_dump
var_dump($tauxDeMarge); // float 1.2
// Littéraux numériques
// Nombre décimal entier
$n = 123;
// Nombre décimal réel
$x = 123.45;
// notation scientifique
$e = 1.23e2; // 123
// nombre hexadécimal
$h = 0x7B; //précédé d'un 0x pour préciser la nature hexadécimale, 7 x 16 + 11 = 112 + 11 = 123
// nombre octal
$o = 0o173; // précédé de 0o, 1 x 64 + 7x 8 + 3 = 123
// nombre binaire
$b = 0b1111011; // précédé de 0b, 64 + 32+ 16 + 8 + 0 + 2 + 1 = 123
//Littéraux chaîne de caractères ...
// entre simples quotes
$s1 = 'PHP';
$s2 = 'J\'aime PHP';
// entre doubles quotes
$s3 = "J'aime PHP";
$s4 = "J'aime \"mon\" PHP";
// Insertion de variables dans une phrase
$couleur = "bleu";
// avec concatenation
var_dump("Le cube ". $couleur); // Le cube bleu
// directement sans concatenation entre doubles quotes (attention, entre doubles quote, il interprete le $, pas entre simples)
var_dump("Le cube $couleur"); //Le cube bleu
// avec encapsulation des variables
var_dump("Les fleurs {$couleur}es"); //les fleurs bleues, sans {}, il cherche la variable $couleures et ne la trouve pas
// Littéraux booléens
$ok = true;
$ko = false;
//Constantes en SNAKE_CASE sans $ avec le mot clé const
const PI_SUR_3 = 3.1416 / 3;
//PHP ne type pas ses variables
// Fonction get_debug_type pour savoir le type
var_dump(get_debug_type($couleur)); // string
// évaluation indirecte : 
$admin = "Bob";
// Je ne connais que le nom de la variable
$var = "admin";
//Pour obtenir la valeur de la variable dont le nom est la valeur de la variable $var
var_dump($$var); //Bob
//pousser encore plus loin....
$var2 = "var";
var_dump($$$var2); //Bob