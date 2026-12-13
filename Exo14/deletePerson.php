<?php
// Exo 15 : supprime la personne dont l'id est reçu de formDelete.php
require "db.php";
// Session : garde le message d'erreur jusqu'au formulaire (superglobale $_SESSION, cours ch6, slide 76)
session_start();

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["valId"] ?? "", FILTER_VALIDATE_INT);

if ($id === false) {
    $_SESSION["error"] = "Id invalide.";
    header("Location: formDelete.php");
    exit;
}

// [Cours ch5, slide 102] Requête préparée DELETE ; WHERE limite la suppression à une seule ligne
$stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
$stmt->execute([$id]);

// rowCount() : nombre de lignes supprimées
if ($stmt->rowCount() === 0) {
    $_SESSION["error"] = "Aucune personne avec l'id $id.";
    header("Location: formDelete.php");
    exit;
}

header("Location: persons.php");
exit;
