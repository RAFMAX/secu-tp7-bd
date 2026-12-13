<?php
// Exo 16 : insertion d'une personne
require "db.php";
// Session : garde le message d'erreur jusqu'au formulaire (superglobale $_SESSION, cours ch6, slide 76)
session_start();

// Variable superglobale $_POST (cours ch6, slide 76)
$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$points = $_POST["points"] ?? "";

// Validation côté serveur (condition, slide 67)
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    $_SESSION["error"] = "Formulaire incomplet ou invalide : remplissez tous les champs.";
    header("Location: formAdd.php");
    exit;
}

// Longueur limitée à la taille des colonnes VARCHAR(50) (condition, slide 67)
if (mb_strlen($nom) > 50 || mb_strlen($prenom) > 50) {
    $_SESSION["error"] = "Le nom et le prénom sont limités à 50 caractères.";
    header("Location: formAdd.php");
    exit;
}

// Refuse les nombres démesurés (1e999 par exemple) ; abs() donne la valeur absolue
if (abs((float) $points) > 1000000) {
    $_SESSION["error"] = "Points : la valeur doit être comprise entre -1000000 et 1000000.";
    header("Location: formAdd.php");
    exit;
}

// [Cours ch5, slide 91] Requête préparée INSERT (protège contre l'injection SQL)
$stmt = $pdo->prepare("INSERT INTO person (nom, prenom, points) VALUES (?, ?, ?)");
$stmt->execute([$nom, $prenom, $points]);

header("Location: index.php");
exit;
