<?php

// Exercice 2 : Le Panier d'Achats Simplifié

$panier = ["Pomme", "Banane", "Orange"];

echo "=== Panier initial ===\n";
foreach ($panier as $produit) {
    echo $produit . "\n";
}

$panier[] = "Fraise";

echo "\n=== Panier mis à jour ===\n";
foreach ($panier as $produit) {
    echo $produit . "\n";
}