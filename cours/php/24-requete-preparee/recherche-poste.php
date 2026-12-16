<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=esport;charset=utf8mb4',
        'root',
        'root'
    );
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$joueurs = [];
$posteSaisi = '';

if (isset($_GET['poste']) && !empty($_GET['poste'])) {
    $posteSaisi = $_GET['poste'];

    $requete = $pdo->prepare(
        'SELECT * FROM joueur WHERE poste = :poste'
    );

    $requete->execute(['poste' => $posteSaisi]);

    $joueurs = $requete->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Recherche par poste</title>
</head>

<body>

    <h1>Rechercher des joueurs par poste</h1>

    <form method="get" action="recherche-poste.php">

        <label for="poste">Choisir un poste :</label>

        <select name="poste" id="poste">
            <option value="">-- Choisir un poste --</option>
            <option value="Duelliste">Duelliste</option>
            <option value="Support">Support</option>
            <option value="Sentinelle">Sentinelle</option>
            <option value="Initiateur">Initiateur</option>
        </select>

        <button type="submit">Rechercher</button>

    </form>

    <?php if (!empty($posteSaisi)): ?>

        <h2>Résultats pour : <?= htmlspecialchars($posteSaisi) ?></h2>

        <?php if (count($joueurs) > 0): ?>

            <table border="1">
                <thead>
                    <tr>
                        <th>Pseudo</th>
                        <th>Poste</th>
                        <th>Score</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($joueurs as $joueur): ?>
                        <tr>
                            <td><?= htmlspecialchars($joueur['pseudo']) ?></td>
                            <td><?= htmlspecialchars($joueur['poste']) ?></td>
                            <td><?= htmlspecialchars($joueur['score_saison']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p>
                <?= count($joueurs) ?> joueur(s) trouvé(s).
            </p>

        <?php else: ?>

            <p>Aucun joueur trouvé pour ce poste.</p>

        <?php endif; ?>

    <?php endif; ?>

</body>

</html>
