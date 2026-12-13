<?php
// Exo 14 : met à jour la personne dont l'id est reçu de formUpdate.php
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["valId"] ?? "", FILTER_VALIDATE_INT);
$nom = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Saisie contrôlée côté serveur (condition, slide 67)
if ($id === false || $nom === "" || $prenom === "" || !is_numeric($points)) {
    header("Location: formUpdate.php");
    exit;
}

// [Cours slide __] Requête préparée UPDATE, limitée à l'id demandé par WHERE
$stmt = $pdo->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->execute([$nom, $prenom, $points, $id]);

header("Location: persons.php");
exit;
