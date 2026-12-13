<?php
// Exo 16 : Modifier une personne
// Message d'erreur laissé par la page de traitement, affiché une seule fois (cours ch6, slide 76)
session_start();
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Modifier une personne</h2>

        <?php if ($error !== ""): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <!-- [Cours ch5, slide 97] Formulaire en POST vers updatePerson.php -->
        <form action="updatePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <input type="number" id="id" name="id" class="form_field" min="1" required>
            </div>
            <div class="form_group">
                <label class="form_label" for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" class="form_field" maxlength="50" required>
            </div>
            <div class="form_group">
                <label class="form_label" for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" class="form_field" maxlength="50" required>
            </div>
            <div class="form_group">
                <label class="form_label" for="points">Points:</label>
                <input type="number" id="points" name="points" class="form_field" step="any" required>
            </div>
            <div class="form_buttons">
                <button type="submit" class="btn-edit">Modifier</button>
                <!-- Annuler : retour sans enregistrer (formnovalidate ignore les champs required) -->
                <button type="submit" class="btn-cancel" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>
