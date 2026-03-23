<?php

include_once '../User.php';

// créeation d'un objets

$unUser = new User("Jean-Kevin");

var_dump($unUser);

$unUser -> emprunter();

var_dump($unUser);

echo $unUser->toString();

echo "Le nom de l'utilisateur est : " . $unUser->getNom();
echo "Prenom de l'utilisateur : " . $unUser->getPrenom();
echo "Date de naissance de l'utilisateur : " . $unUser->getAnneeNaissance();


?>