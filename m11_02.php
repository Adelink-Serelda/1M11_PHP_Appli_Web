<?php
//Afficher la configuration de PHP
//phpinfo();
//Commande echo pour envoyer vers le client
echo "Hello !";
//Pas de fin de PHP saif si contenu HTML à la suite
?>
<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <title>Cours 02</title>
    </head>

    <body>
        <!-- Insertion de données PHP avec echo. -->
         <p><?php echo "Hello Adelin !" ?></p>
         <!-- Insertion de PHP avec raccourci. -->
         <p><?= "Hello Fabien !" ?></p>
    </body>
    
</html>
