<?php
// Exo 16 : page principale, le tableau est lu dans la base de données
require "db.php";

// [Cours ch5, slides 83-84] SELECT puis fetchAll() : tableau associatif des personnes
$persons = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

// count() : nombre de lignes (cours ch6, slide 65)
$lignes = count($persons);

// Total des points avec une boucle foreach (slide 69)
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - PHP + MySQL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table id="table_persons">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Points</th>
                    <th>Select</th>
                </tr>
            </thead>
            <tbody>
                <!-- La colonne N° affiche l'id de la base : c'est lui qu'on saisit pour modifier ou supprimer -->
                <?php foreach ($persons as $person): ?>
                    <tr class="row">
                        <td class="col_number"><?= (int) $person["id"] ?></td>
                        <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
                        <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
                        <td class="col_number"><?= (float) $person["points"] ?></td>
                        <td class="col_chkbox"><input type="checkbox"></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div id="container_summary">
            <p id="p1"><?= $lignes ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?= $points ?></p>
        </div>

        <!-- Chaque bouton ouvre sa page PHP -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button class="btn-consol" type="submit">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button class="btn-del" type="submit">Supprimer</button>
            </form>
            <form action="formUpdate.php" method="get">
                <button class="btn-edit" type="submit">Modifier</button>
            </form>
            <form action="formAdd.php" method="get">
                <button class="btn-add" type="submit">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>
