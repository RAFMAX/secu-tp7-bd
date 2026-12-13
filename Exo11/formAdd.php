<?php // Exo 13 : formulaire d'insertion (ni CSS, ni JavaScript) ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Insertion</title>
</head>
<body>
    <!-- [Cours slide __] Formulaire envoyé en POST vers addPerson.php -->
    <form action="addPerson.php" method="POST">
        <p><label for="form_nom">Nom:</label> <input type="text" name="valNom" id="form_nom" required></p>
        <p><label for="form_prenom">Prénom:</label> <input type="text" name="valPrenom" id="form_prenom" required></p>
        <p><label for="form_points">Points:</label> <input type="number" step="any" name="valPoints" id="form_points" required></p>
        <p><button type="submit">Insérer</button></p>
    </form>
</body>
</html>
