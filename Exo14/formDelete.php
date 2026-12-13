<?php
// Exo 15 : formulaire de suppression (ni CSS, ni JavaScript)
// Message d'erreur laissé par la page de traitement, affiché une seule fois (cours ch6, slide 76)
session_start();
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
</head>
<body>
    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <!-- [Cours ch5, slide 102] Formulaire envoyé en POST vers deletePerson.php -->
    <form action="deletePerson.php" method="POST">
        <p><label for="form_id">id:</label> <input type="number" name="valId" id="form_id" min="1" required></p>
        <p><button type="submit">Delete</button></p>
    </form>
</body>
</html>
