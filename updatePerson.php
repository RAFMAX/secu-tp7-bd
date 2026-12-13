<?php
// Exo 16 : mise à jour d'une personne
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$points = $_POST["points"] ?? "";

// Validation côté serveur (condition, slide 67)
if ($id === false || $nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formUpdate.php");
    exit;
}

// [Cours slide __] Requête préparée UPDATE, limitée à l'id demandé
$stmt = $pdo->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->execute([$nom, $prenom, $points, $id]);

header("Location: index.php");
exit;
