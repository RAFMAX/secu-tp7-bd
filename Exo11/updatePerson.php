<?php
// Exo 14 : met à jour la personne dont l'id est reçu de formUpdate.php
require "db.php";
// Session : garde le message d'erreur jusqu'au formulaire (superglobale $_SESSION, cours ch6, slide 76)
session_start();

// Variable superglobale $_POST (cours ch6, slide 76)
$id = filter_var($_POST["valId"] ?? "", FILTER_VALIDATE_INT);
$nom = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

// Saisie contrôlée côté serveur (condition, slide 67)
if ($id === false || $nom === "" || $prenom === "" || !is_numeric($points)) {
    $_SESSION["error"] = "Formulaire incomplet ou invalide : remplissez tous les champs.";
    header("Location: formUpdate.php");
    exit;
}

// Longueur limitée à la taille des colonnes VARCHAR(50) (condition, slide 67)
if (mb_strlen($nom) > 50 || mb_strlen($prenom) > 50) {
    $_SESSION["error"] = "Le nom et le prénom sont limités à 50 caractères.";
    header("Location: formUpdate.php");
    exit;
}

// Refuse les nombres démesurés (1e999 par exemple) ; abs() donne la valeur absolue
if (abs((float) $points) > 1000000) {
    $_SESSION["error"] = "Points : la valeur doit être comprise entre -1000000 et 1000000.";
    header("Location: formUpdate.php");
    exit;
}

// On vérifie que l'id existe (rowCount() d'un UPDATE vaut 0 si rien n'a changé)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM person WHERE id = ?");
$stmt->execute([$id]);
if ($stmt->fetchColumn() == 0) {
    $_SESSION["error"] = "Aucune personne avec l'id $id.";
    header("Location: formUpdate.php");
    exit;
}

// [Cours ch5, slide 98] Requête préparée UPDATE, limitée à l'id demandé par WHERE
$stmt = $pdo->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->execute([$nom, $prenom, $points, $id]);

header("Location: persons.php");
exit;
