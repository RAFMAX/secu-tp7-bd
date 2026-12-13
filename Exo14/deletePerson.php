<?php
// Exo 15 : supprime la personne dont l'id est reçu de formDelete.php
require "db.php";

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["valId"] ?? "", FILTER_VALIDATE_INT);

if ($id === false) {
    header("Location: formDelete.php");
    exit;
}

// [Cours slide __] Requête préparée DELETE ; WHERE limite la suppression à une seule ligne
$stmt = $pdo->prepare("DELETE FROM person WHERE id = ?");
$stmt->execute([$id]);

header("Location: persons.php");
exit;
