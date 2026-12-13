<?php
// Exo 13 : récupère les données de formAdd.php et les insère dans la table person
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$nom = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Saisie contrôlée côté serveur (condition, slide 67)
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formAdd.php");
    exit;
}

// [Cours slide __] Requête préparée : les valeurs sont transmises à part (pas d'injection SQL)
$stmt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
$stmt->execute([$nom, $prenom, $points]);

// Redirection vers persons.php
header("Location: persons.php");
exit;
