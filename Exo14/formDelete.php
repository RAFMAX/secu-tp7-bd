<?php // Exo 15 : formulaire de suppression (ni CSS, ni JavaScript) ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
</head>
<body>
    <!-- [Cours slide __] Formulaire envoyé en POST vers deletePerson.php -->
    <form action="deletePerson.php" method="POST">
        <p><label for="form_id">id:</label> <input type="number" name="valId" id="form_id" min="1" required></p>
        <p><button type="submit">Delete</button></p>
    </form>
</body>
</html>
