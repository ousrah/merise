<?php
// Configuration générale du cours
define('COURSE_TITLE', 'Manipuler les bases de données - Merise');
define('COURSE_AUTHOR', 'Formateur ISMO'); 
define('COURSE_LAST_UPDATE', 'Janvier 2026');

// Structure du cours pour générer le sommaire dynamiquement
$course_parts = [
    "Partie 1 : Concevoir une base de données" => [
        ['id' => 'analyser-cdc', 'title' => "A - Analyser le cahier des charges"],
        ['id' => 'cahier-charges', 'title' => "Le Cahier des Charges"],
        ['id' => 'perimetre', 'title' => "Périmètre du projet"],
        ['id' => 'analyse-donnees', 'title' => "Analyse des données et Phases"]
    ],
    "Partie 2 : Modéliser les données" => [
        ['id' => 'contraintes-regles', 'title' => "1. Contraintes et Règles de Gestion"],
        ['id' => 'dictionnaire-donnees', 'title' => "2. Dictionnaire des Données"],
        ['id' => 'graphe-df', 'title' => "3. Dépendances Fonctionnelles (DF)"],
        ['id' => 'regles-passage', 'title' => "4. Règles de Passage au MCD"],
        ['id' => 'construction-mcd', 'title' => "5. Construction du MCD"]
    ],
    "Partie 3 : Normaliser les données" => [
        ['id' => 'formes-normales', 'title' => "1. Les Formes Normales (1FN - 4FN)"],
        ['id' => 'passage-mld', 'title' => "2. Règles de passage MCD vers MLD"],
        ['id' => 'mld-final', 'title' => "3. MLD Final : Centre de Formation"]
    ]
];
?>
