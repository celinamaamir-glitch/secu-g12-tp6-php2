<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : addPerson.php
// =======================================================

// Démarrage de la session pour accéder au tableau
// des personnes enregistré dans les autres pages.
// Référence du cours : slides 120 et 125 ($_SESSION).

session_start();

// Vérification que le formulaire a été envoyé
// avec la méthode POST.
// Référence du cours : slide 91 ($_POST).

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupération des données envoyées par le formulaire.
    // Référence du cours : slides 90 et 91 ($_POST).

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $points = $_POST["points"];

    // Création d'une nouvelle personne sous forme
    // de tableau associatif.
    // Référence du cours : slide 64 (tableaux associatifs).

    $newPerson = [
        "nom" => $nom,
        "prenom" => $prenom,
        "points" => $points
    ];

    // Ajout de la nouvelle personne à la fin
    // du tableau enregistré dans la session.

    $_SESSION["persons"][] = $newPerson;

    // Redirection vers la page principale.
    // Référence : TP6 PHP2, page 8.

    header("Location: index.php");
    exit();
}
?>