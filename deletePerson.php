<?php
// Exo 16 : suppression d'une personne
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);

if ($id === false) {
    header("Location: formDelete.php");
    exit;
}

// [Cours slide __] Requête préparée DELETE
$stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
