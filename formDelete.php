<?php // Exo 16 : Supprimer une personne ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <h2>Supprimer une personne</h2>

        <!-- [Cours slide __] Formulaire en POST vers deletePerson.php -->
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <input type="number" id="id" name="id" class="form_field" min="1" required>
            </div>
            <div class="form_buttons">
                <button type="submit" class="btn-del">Supprimer</button>
                <!-- Annuler : retour sans enregistrer (formnovalidate ignore les champs required) -->
                <button type="submit" class="btn-cancel" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
            </div>
        </form>
    </div>
</body>
</html>
