<?php

declare(strict_types= 1);
//Exemple de classe
class Stylo //Toujours avec une majuscule
{
    //Declaration des propriétés (initialisées à null par précaution)
    public ?string $marque = null;

    //Constructeur unique (facultatif)
    public function __construct(string $marque)  //Le constructeur ne retourne PAS
    {
        $this->marque = $marque; //$this = instance en cours de construction
    }

    //Déclaration des méthodes
    public function ecrire(): void
    {
        echo "Le stylo {$this ->marque} écrit"; //$this = instance sur laquelle a été appelée la méthode
    }
}

class StyloBille extends Stylo 
{
    // Nouvelle propriété
    public ?string $couleur = null;
    //Redéfinition
    public function ecrire(): void
    {
        echo parent::ecrire() . " en {this->couleur}";
    }
}

// Exemple d'héritage
$styloBille = new StyloBille("Bic"); // Constructeur hérité
$styloBille->couleur = "bleu";
$styloBille->ecrire(); // Le stylo Bic écrit en bleu

//Exemple
$s = new Stylo("Bic");
$sb = new StyloBille("Pentel");
var_dump($s instanceof Stylo);        //true
var_dump($s instanceof StyloBille);   //false
var_dump($sb instanceof Stylo);       //true (instanceof tient compte de la chaine d'héritage)
var_dump($sb instanceof StyloBille);  //true

//Instanceof est un opérateur

//Une classe finale ne peut pas être étendue
final class A
{
}
// Erreur !
// classe Aplus extends A
// {
// }

class B
{
    public final function f()
    {
    }
}
//class Bplus extends B
//{
//    public function f()  // Erreur !
//    {}
//}
// final méthode, ne peut pas être redéfinie dans les classes étendues