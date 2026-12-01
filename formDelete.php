<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : formDelete.php
// =======================================================

// Démarrage de la session PHP.
// Cela permet de récupérer les données des personnes.
session_start();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>

    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Supprimer une personne</h1>

    <!-- Formulaire de suppression -->
    <!-- Les données seront envoyées vers deletePerson.php -->
    <form action="deletePerson.php" method="POST">

        <!-- Champ permettant de saisir l'identifiant -->
        <label for="id">ID :</label>

        <input
            type="number"
            id="id"
            name="id"
            min="1"
            required
        >

        <br><br>

        <!-- Bouton pour confirmer la suppression -->
        <button type="submit">Supprimer</button>

       <!-- Bouton pour annuler et retourner à index.php -->
<a href="index.php">Annuler</a>

    </form>

</body>
</html>