<?php
$messageAccueil = '';
if (isset($_POST['pseudo']) && !empty($_POST['pseudo'])) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $messageAccueil .= '<p>Bienvenue, ' . $pseudoSaisi . ' !</p>';
}
if (isset($_POST['equipe']) && !empty($_POST['equipe'])) {
    $equipeSaisie = htmlspecialchars($_POST['equipe']);
    $messageAccueil .= '<p>Tu fais partie de l\'équipe ' . $equipeSaisie . ' !</p>';
}

$titrePage = 'exercice';
include 'entete.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Compétition e-sport</title>
</head>

<body>
    <h1>Rejoindre la compétition</h1>
    <?php echo $messageAccueil; ?>
    <p id="poste">Aucun poste choisi pour le moment.</p>
    <form method="post" action="exercice.php">
        <label for="pseudo">Choisir un pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>
        <br><br>
        <label for="equipe">Choisir une équipe :</label>
        <input type="text" id="equipe" name="equipe" required>
        <br><br>
        <button type="submit">Valider</button>
    </form>
    <h1>Compétition e-sport</h1>
    <p>Choisis ton poste :</p>
    <ul>
        <li>
            <a href="#" onclick="choisirPoste('Duelliste'); return false;">
                Duelliste
            </a>
        </li>
        <li>
            <a href="#" onclick="choisirPoste('Support'); return false;">
                Support
            </a>
        </li>
        <li>
            <a href="#" onclick="choisirPoste('Sentinelle'); return false;">
                Sentinelle
            </a>
        </li>
    </ul>
    <script>
        function choisirPoste(poste) {
            document.getElementById('poste').textContent =
                'Poste choisi : ' + poste;
        }
    </script>
</body>
<?php include 'pied.php'; ?>

</html>
