<?php
session_start();

// Un client connecté n'a rien à faire ici : retour à son espace client
if (isset($_SESSION["client_id"]) && !isset($_SESSION["id"])) {
    header("Location: espace-client.php");
    exit;
}

// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
// ... et, parmi elles, à l'administrateur
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

// Formulaires envoyés (ajouter, modifier ou supprimer)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"];

    if ($action === "ajouter") {
        $requete = $pdo->prepare("INSERT INTO actualites (titre, lien, description, date_publication) VALUES (?, ?, ?, ?)");
        $requete->execute([$_POST["titre"], $_POST["lien"], $_POST["description"], $_POST["date_publication"]]);
    }

    if ($action === "modifier") {
        $requete = $pdo->prepare("UPDATE actualites SET titre = ?, lien = ?, description = ?, date_publication = ? WHERE id = ?");
        $requete->execute([$_POST["titre"], $_POST["lien"], $_POST["description"], $_POST["date_publication"], $_POST["id"]]);
    }

    if ($action === "supprimer") {
        $requete = $pdo->prepare("DELETE FROM actualites WHERE id = ?");
        $requete->execute([$_POST["id"]]);
    }

    // On revient sur la page pour afficher la liste à jour
    header("Location: gerer-actualites.php");
    exit;
}

// Actualité en cours de modification (lien "Modifier" de la liste)
$aModifier = null;
if (isset($_GET["modifier"])) {
    $requete = $pdo->prepare("SELECT * FROM actualites WHERE id = ?");
    $requete->execute([$_GET["modifier"]]);
    $aModifier = $requete->fetch();
}

// Liste de toutes les actualités, la plus récente en premier
$actualites = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Gérer les actualités</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Gérer les actualités</h1>
                <a class="bouton" href="espace.php">← Retour à mon espace</a>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <!-- Formulaire : ajouter, ou modifier si on a cliqué sur "Modifier" -->
                <form class="carte formulaire-large" action="gerer-actualites.php" method="post">
                    <?php if ($aModifier) { ?>
                        <h2 class="h2">Modifier l'actualité</h2>
                        <input type="hidden" name="action" value="modifier">
                        <input type="hidden" name="id" value="<?php echo $aModifier["id"]; ?>">
                    <?php } else { ?>
                        <h2 class="h2">Ajouter une actualité</h2>
                        <input type="hidden" name="action" value="ajouter">
                    <?php } ?>

                    <div class="cartes cartes-2">
                        <p>
                            <label class="formulaire-label" for="titre">Nom de l'actualité</label><br>
                            <input class="formulaire-input" type="text" id="titre" name="titre" maxlength="150" required value="<?php echo $aModifier ? htmlspecialchars($aModifier["titre"]) : ""; ?>">
                        </p>
                        <p>
                            <label class="formulaire-label" for="lien">Lien de l'article</label><br>
                            <input class="formulaire-input" type="url" id="lien" name="lien" maxlength="255" required value="<?php echo $aModifier ? htmlspecialchars($aModifier["lien"]) : ""; ?>">
                        </p>
                        <p>
                            <label class="formulaire-label" for="date_publication">Date et heure</label><br>
                            <input class="formulaire-input" type="datetime-local" id="date_publication" name="date_publication" required value="<?php echo $aModifier ? date("Y-m-d\TH:i", strtotime($aModifier["date_publication"])) : ""; ?>">
                        </p>
                    </div>
                    <p>
                        <label class="formulaire-label" for="description">Description</label><br>
                        <textarea class="formulaire-input formulaire-texte" id="description" name="description" required><?php echo $aModifier ? htmlspecialchars($aModifier["description"]) : ""; ?></textarea>
                    </p>

                    <button class="formulaire-button" type="submit"><?php echo $aModifier ? "Enregistrer" : "Ajouter"; ?></button>
                    <?php if ($aModifier) { ?><a class="bouton" href="gerer-actualites.php">Annuler</a><?php } ?>
                </form>

                <!-- Liste des actualités -->
                <div class="carte margin">
                    <h2 class="h2">Liste des actualités</h2>
                    <?php if (count($actualites) == 0) { ?>
                        <p>Aucune actualité pour le moment.</p>
                    <?php } else { ?>
                    <table class="tableau">
                        <tr>
                            <th>Date et heure</th>
                            <th>Nom</th>
                            <th>Lien</th>
                            <th>Actions</th>
                        </tr>
                        <?php foreach ($actualites as $a) { ?>
                        <tr>
                            <td><?php echo date("d/m/Y H:i", strtotime($a["date_publication"])); ?></td>
                            <td><?php echo htmlspecialchars($a["titre"]); ?></td>
                            <td><a href="<?php echo htmlspecialchars($a["lien"]); ?>" target="_blank">Voir l'article</a></td>
                            <td>
                                <a class="bouton" href="gerer-actualites.php?modifier=<?php echo $a["id"]; ?>">Modifier</a>
                                <form action="gerer-actualites.php" method="post" onsubmit="return confirm('Supprimer cette actualité ?');" style="display: inline;">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?php echo $a["id"]; ?>">
                                    <button type="submit" class="bouton-supprimer">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                    <?php } ?>
                </div>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
