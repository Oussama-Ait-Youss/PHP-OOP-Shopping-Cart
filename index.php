<?php

require_once 'Article.php';

echo "=== Workshop OOP - Système de gestion de contenu ===" . PHP_EOL . PHP_EOL;

// Afficher le nombre total d'articles AVANT création
echo "Nombre d'articles avant création: " . Article::getTotalArticles() . PHP_EOL . PHP_EOL;

// Créer le premier article
$article1 = new Article(
    "Sarah Martin",
    "Introduction à la POO en PHP",
    "La programmation orientée objet est un paradigme essentiel pour structurer du code maintenable et réutilisable. Dans cet article, nous allons explorer les concepts fondamentaux de la POO en PHP."
);

// Afficher le premier article
echo $article1 . PHP_EOL;

// Publier le premier article
$article1->publish();

echo "--- Après publication ---" . PHP_EOL;
echo $article1 . PHP_EOL;

// Créer un deuxième article SANS body
$article2 = new Article("John Doe", "Les bases de PHP");

echo $article2 . PHP_EOL;

// Modifier le titre du deuxième article
$article2->setTitle("PHP pour les débutants - Guide complet");

echo "--- Après modification ---" . PHP_EOL;
echo $article2 . PHP_EOL;

// Afficher le nombre total d'articles créés
echo "Nombre total d'articles créés: " . Article::getTotalArticles() . PHP_EOL . PHP_EOL;

// Tester l'accès à une propriété via getter
echo "L'auteur du premier article est: " . $article1->getAuthor() . PHP_EOL;
echo "Type de contenu: " . $article1->getType() . PHP_EOL;

echo PHP_EOL . "=== Fin du workshop ===" . PHP_EOL;
