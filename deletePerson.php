<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : deletePerson.php
// =======================================================

// Démarrage de la session pour accéder au tableau
// des personnes enregistré dans les autres pages.
session_start();

// Vérification que le formulaire a été envoyé
// avec la méthode POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Vérification de l'existence de l'identifiant.
    if (isset($_POST["id"])) {

        // Récupération de l'identifiant.
        $id = $_POST["id"];

        // Vérification que l'identifiant est un entier positif.
        if (filter_var($id, FILTER_VALIDATE_INT) !== false
            && $id >= 1
            && isset($_SESSION["persons"])) {

            // Conversion du numéro de ligne en indice PHP.
            $indice = $id - 1;

            // Vérification que la personne existe.
            if (isset($_SESSION["persons"][$indice])) {

                // Suppression de la personne sélectionnée.
                // Référence : cours, tableaux et fonction unset().
                unset($_SESSION["persons"][$indice]);

                // Réorganisation des indices du tableau.
                $_SESSION["persons"] = array_values($_SESSION["persons"]);
            }
        }
    }

    // Retour vers la page principale.
    header("Location: index.php");
    exit();
}

// Retour vers index.php si le fichier est ouvert directement.
header("Location: index.php");
exit();

?>