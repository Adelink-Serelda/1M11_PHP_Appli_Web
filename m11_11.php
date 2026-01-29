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
/* Pour travailler proprement on isole les classes dans des fichiers séparés nommés par le nom de la classe, 
ici ça devrait être Stylo.php */

//Inclusion de la classe Stylo
//require 'Stylo.php'; // Copier-coller ! (ici en commentaire puisque pas de fichier séparé)
//Utilisation
$stylo = new Stylo("Bic");
$stylo->ecrire(); // Le Stylo Bic écrit