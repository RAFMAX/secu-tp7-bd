<?php
// Connexion MySQL partagée par toutes les pages.
// Paramètres imposés par l'énoncé : localhost, port 3306, utilisateur root, mot de passe vide.
// [Cours ch5, slides 80-82] PDO : objet de connexion à la base db_persons
$pdo = new PDO(
    "mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4",
    "root",
    "",
    // En cas d'erreur SQL, PDO lève une exception
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
