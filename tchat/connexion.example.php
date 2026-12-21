<?php

// Copie ce fichier en "connexion.php" et remplace les valeurs par les tiennes.
// connexion.php est ignore par Git, donc ton mot de passe n'est jamais publie.

try
{
    $bdd = new PDO(
        'mysql:host=TON_SERVEUR;dbname=TA_BASE;charset=utf8',
        'TON_UTILISATEUR',
        'TON_MOT_DE_PASSE'
    );
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}
?>
