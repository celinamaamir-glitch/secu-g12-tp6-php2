

<?php
// =======================================================
// TP 6 PHP - Partie 2
// Fichier : index.php
// =======================================================

// Démarrage de la session PHP.
// La session permet de conserver les données
// entre plusieurs pages du même site.
// Référence : cours, slides 119 à 124 ($_SESSION).

session_start();

// Vérifier si le tableau des personnes existe déjà
// dans la session.
if (!isset($_SESSION["persons"])) {

    // Initialisation du tableau associatif $persons.
    // Chaque personne possède trois attributs :
    // nom, prenom et points.
    // Référence : cours, slide 64 (tableaux associatifs).

    $_SESSION["persons"] = [
        [
            "nom" => "nom1",
            "prenom" => "prenom1",
            "points" => 5
        ],
        [
            "nom" => "nom2",
            "prenom" => "prenom2",
            "points" => 10
        ],
        [
            "nom" => "nom3",
            "prenom" => "prenom3",
            "points" => 15
        ]
    ];
}

// Récupération du tableau des personnes depuis la session.
$persons = $_SESSION["persons"];

// Initialisation du nombre de lignes.
$lignes = 0;

// Initialisation du total des points.
$points = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>

    <!-- Liaison avec la feuille de style CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Gestion des personnes</h1>

    <table>
        <!-- En-tête du tableau -->
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Sélection</th>
            </tr>
        </thead>

        <tbody>

            <?php
            // Parcours du tableau $persons.
            // Référence du cours : Slide 69 (Les boucles).

            foreach ($persons as $person) {

                // Incrémentation du numéro de ligne.
                $lignes++;

                // Ajout des points de la personne au total.
                $points += $person["points"];
            ?>

                <!-- Affichage d'une ligne pour chaque personne -->
                <tr class="row">

                    <td class="col_number">
                        <?php echo $lignes; ?>
                    </td>

                    <td class="col_text">
                        <?php echo $person["nom"]; ?>
                    </td>

                    <td class="col_text">
                        <?php echo $person["prenom"]; ?>
                    </td>

                    <td class="col_number">
                        <?php echo $person["points"]; ?>
                    </td>

                    <td class="col_chkbox">
                        <input type="checkbox">
                    </td>

                </tr>

            <?php
            }
            ?>

        </tbody>
    </table>

    <!-- Résumé du tableau -->
    <p id="p1">
        <?php echo $lignes; ?> ligne(s)
    </p>

    <p id="p3">
        Total points : <?php echo $points; ?>
    </p>

    <!-- Boutons de contrôle -->
    <div class="buttons">

        <a href="dataJson.php">Console Tableau</a>

        <a href="formDelete.php">Supprimer</a>

        <a href="formAdd.php">Ajouter</a>

    </div>

</body>
</html>
