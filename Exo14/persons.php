<?php
// Exo 12 : affiche le contenu de la table person
require "db.php";

// [Cours ch5, slides 83-84] query() : exécute une requête SELECT ; fetchAll() : récupère toutes les lignes
$persons = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <table border="1">
        <!-- Boucle foreach (cours ch6, slide 69) : une ligne HTML par ligne de la table -->
        <?php foreach ($persons as $person): ?>
            <tr>
                <td><?= (int) $person["id"] ?></td>
                <!-- htmlspecialchars() : protège contre l'injection de HTML -->
                <td><?= htmlspecialchars($person["nom"]) ?></td>
                <td><?= htmlspecialchars($person["prenom"]) ?></td>
                <td><?= (float) $person["points"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
