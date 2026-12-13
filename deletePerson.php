<?php
// Exo 16 : suppression d'une personne
require "db.php";
// Session : garde le message d'erreur jusqu'au formulaire (superglobale $_SESSION, cours ch6, slide 76)
session_start();

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

if ($id === false) {
    $_SESSION["error"] = "Id invalide.";
    header("Location: formDelete.php");
    exit;
}

// [Cours ch5, slide 102] Requête préparée DELETE
$stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
$stmt->execute([$id]);

// rowCount() : nombre de lignes supprimées
if ($stmt->rowCount() === 0) {
    $_SESSION["error"] = "Aucune personne avec l'id $id.";
    header("Location: formDelete.php");
    exit;
}

header("Location: index.php");
exit;
