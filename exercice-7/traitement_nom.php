<?php

// Exercice 7 : Traitement du formulaire GET

$nom = $_GET['nom'] ?? 'inconnu';

echo "Bonjour, $nom !";