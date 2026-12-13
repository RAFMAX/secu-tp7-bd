<?php // Exo 14 : formulaire de mise à jour (ni CSS, ni JavaScript) ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mise à jour</title>
</head>
<body>
    <!-- [Cours slide __] Formulaire envoyé en POST vers updatePerson.php -->
    <form action="updatePerson.php" method="POST">
        <p><label for="form_id">id:</label> <input type="number" name="valId" id="form_id" min="1" required></p>
        <p><label for="form_nom">Nom:</label> <input type="text" name="valNom" id="form_nom" required></p>
        <p><label for="form_prenom">Prénom:</label> <input type="text" name="valPrenom" id="form_prenom" required></p>
        <p><label for="form_points">Points:</label> <input type="number" step="any" name="valPoints" id="form_points" required></p>
        <p><button type="submit">Edit</button></p>
    </form>
</body>
</html>
