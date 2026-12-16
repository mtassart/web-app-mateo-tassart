<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

// Récupération de toutes les équipes
$requete = $pdo->query("SELECT * FROM equipe ORDER BY annee_creation");

// Récupération des résultats
$equipes = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
</head>

<body>

    <h1>Liste des équipes e-sport</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Pays</th>
                <th>Année de création</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($equipes as $equipe) { ?>
                <tr>
                    <td><?= htmlspecialchars($equipe['nom']) ?></td>
                    <td><?= htmlspecialchars($equipe['pays']) ?></td>
                    <td><?= htmlspecialchars($equipe['annee_creation']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>

</html>
