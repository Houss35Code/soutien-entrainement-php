<?php

// Exercice 4 : La Calculatrice Simple

function addition($a, $b) {
    return $a + $b;
}

function soustraction($a, $b) {
    return $a - $b;
}

$resultatAddition    = addition(15, 8);
$resultatSoustraction = soustraction(15, 8);

echo "15 + 8 = $resultatAddition\n";
echo "15 - 8 = $resultatSoustraction\n";