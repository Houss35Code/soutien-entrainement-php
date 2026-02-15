<?php

// Exercice 3 : Le Dictionnaire

$dictionnaire = [
    "Bonjour"    => "Hello",
    "Au revoir"  => "Goodbye",
    "Merci"      => "Thank you",
];

echo "Traduction de 'Bonjour' : " . $dictionnaire["Bonjour"] . "\n\n";

$dictionnaire["S'il vous plaît"] = "Please";

echo "=== Dictionnaire complet ===\n";
foreach ($dictionnaire as $francais => $anglais) {
    echo "$francais => $anglais\n";
}