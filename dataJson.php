<?php
// Exo 16 : encode en JSON les personnes, le nombre de lignes et le total des points
require "db.php";

// [Cours ch5, slides 83-84] SELECT puis fetchAll()
$persons = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$lignes = count($persons);

// Boucle foreach (cours ch6, slide 69)
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

// [Cours ch3, slide 34] json_encode() : tableau PHP vers texte JSON
$json = json_encode(["data" => $persons, "lignes" => $lignes, "points" => $points], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page json_page">
        <p id="json_output"><?= htmlspecialchars($json) ?></p>
        <form action="index.php" method="get">
            <button type="submit" class="btn-return">Retour</button>
        </form>
    </div>
</body>
</html>
