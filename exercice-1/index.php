<?php

// Exercice 1 : Le Compteur de Mots

$article = "Le développement web est une discipline passionnante et en constante évolution. 
Chaque jour, de nouveaux outils et frameworks voient le jour pour faciliter le travail des développeurs. 
Apprendre PHP, c'est ouvrir la porte à la création de sites web dynamiques et interactifs.";

$nombreCaracteres = strlen($article);
$nombreMots = str_word_count($article);

echo $article;
echo "\n\n";
echo "Cet article contient $nombreCaracteres caractères et $nombreMots mots.";