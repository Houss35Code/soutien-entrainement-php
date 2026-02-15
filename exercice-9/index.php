<?php

// Exercice 9 : Le Gestionnaire de Liste de Courses

$courses = [
    "Pommes" => 3,
    "Lait"   => 1,
    "Pain"   => 2,
];

function afficherCourses($courses) {
    echo "=== Liste de courses ===\n";
    foreach ($courses as $article => $quantite) {
        echo "- $article : $quantite\n";
    }
    echo "\n";
}

function ajouterCourse($courses, $article, $quantite) {
    if (isset($courses[$article])) {
        $courses[$article] += $quantite;
    } else {
        $courses[$article] = $quantite;
    }
    return $courses;
}

// Affichage initial
afficherCourses($courses);

// Ajout d'un nouvel article
$courses = ajouterCourse($courses, "Oeufs", 6);

// Ajout d'un article déjà existant (mise à jour de la quantité)
$courses = ajouterCourse($courses, "Lait", 2);

// Affichage mis à jour
afficherCourses($courses);