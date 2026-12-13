<?php
// Exo 16 : insertion d'une personne
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$points = $_POST["points"] ?? "";

// Validation côté serveur (condition, slide 67)
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formAdd.php");
    exit;
}

// [Cours slide __] Requête préparée INSERT (protège contre l'injection SQL)
$stmt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
$stmt->execute([$nom, $prenom, $points]);

header("Location: index.php");
exit;
