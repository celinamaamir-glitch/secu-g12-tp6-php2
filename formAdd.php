
<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : formAdd.php
// =======================================================

// Ce fichier affiche le formulaire permettant
// de saisir les informations d'une nouvelle personne.
// Référence : TP6 PHP2, page 8.

// Le formulaire envoie les informations vers addPerson.php
// en utilisant la méthode POST.
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>

    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Ajouter une personne</h1>

    <!-- Formulaire d'ajout d'une personne -->
    <form action="addPerson.php" method="POST">

        <!-- Champ pour saisir le nom -->
        <label for="nom">Nom :</label>
        <input
            type="text"
            id="nom"
            name="nom"
            required
        >

        <br><br>

        <!-- Champ pour saisir le prénom -->
        <label for="prenom">Prénom :</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            required
        >

        <br><br>

        <!-- Champ pour saisir les points -->
        <label for="points">Points :</label>
        <input
            type="number"
            id="points"
            name="points"
            required
        >

        <br><br>

        <!-- Bouton pour envoyer les informations -->
        <button type="submit">Ajouter</button>

        <!-- Bouton pour revenir à la page principale -->
        <a href="index.php">
            <button type="button">Annuler</button>
        </a>

    </form>

</body>
</html>
