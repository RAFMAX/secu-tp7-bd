<?php
// Exo 13 : formulaire d'insertion (ni CSS, ni JavaScript)
// Message d'erreur laissé par la page de traitement, affiché une seule fois (cours ch6, slide 76)
session_start();
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Insertion</title>
</head>
<body>
    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <!-- [Cours ch5, slide 90] Formulaire envoyé en POST vers addPerson.php -->
    <form action="addPerson.php" method="POST">
        <p><label for="form_nom">Nom:</label> <input type="text" name="valNom" id="form_nom" maxlength="50" required></p>
        <p><label for="form_prenom">Prénom:</label> <input type="text" name="valPrenom" id="form_prenom" maxlength="50" required></p>
        <p><label for="form_points">Points:</label> <input type="number" step="any" name="valPoints" id="form_points" required></p>
        <p><button type="submit">Insérer</button></p>
    </form>
</body>
</html>
