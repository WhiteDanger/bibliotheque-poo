<?php
require_once 'Livre.php';

// Création d'un livre
$livre = new Livre("Le Petit Prince");

// Test initial
echo "Test 1 - Création :\n";
echo $livre->getTitre() . "\n"; // attendu : Le Petit Prince
echo ($livre->estDisponible() ? "Disponible" : "Emprunté") . "\n\n";

// Test emprunt
$livre->emprunter();
echo "Test 2 - Après emprunt :\n";
echo ($livre->estDisponible() ? "Disponible" : "Emprunté") . "\n\n"; // attendu : Emprunté

// Test retour
$livre->retourner();
echo "Test 3 - Après retour :\n";
echo ($livre->estDisponible() ? "Disponible" : "Emprunté") . "\n\n"; // attendu : Disponible

// Test toString
echo "Test 4 - toString :\n";
echo $livre->toString() . "\n";