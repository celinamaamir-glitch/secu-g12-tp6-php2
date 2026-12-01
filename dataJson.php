<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : dataJson.php
// =======================================================

// Démarrage de la session pour récupérer les personnes.
session_start();

// Récupération du tableau des personnes.
$persons = $_SESSION["persons"] ?? [];

// Initialisation du nombre de lignes.
$lignes = count($persons);

// Initialisation du total des points.
$points = 0;

// Parcours du tableau pour calculer le total des points.
foreach ($persons as $person) {

    // Addition des points de chaque personne.
    $points += $person["points"];
}

// Création d'un tableau associatif contenant
// les trois variables demandées dans l'énoncé.
$data = [
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
];

// Conversion du tableau PHP en format JSON.
// JSON_PRETTY_PRINT permet de présenter le résultat
// de manière lisible avec des retours à la ligne.
$json = json_encode($data, JSON_PRETTY_PRINT);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>

    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Console Tableau</h1>

    <!-- Affichage du résultat JSON -->
    <pre>
        <?php echo htmlspecialchars($json); ?>
    </pre>

    <!-- Bouton permettant de retourner à index.php -->
    <a href="index.php">
        <button type="button">Retour</button>
    </a>

</body>
</html>