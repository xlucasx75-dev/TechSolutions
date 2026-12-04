<?php
session_start();
include "inc/infos.php";
require "inc/bdd.php";

// Toutes les actualités, la plus récente en premier
$actualites = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Actualités</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Actualités</h1>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <?php if (count($actualites) == 0) { ?>
                    <p>Aucune actualité pour le moment.</p>
                <?php } else { ?>
                <div class="cartes">
                    <?php foreach ($actualites as $a) { ?>
                    <div class="carte">
                        <p><?php echo date("d/m/Y à H:i", strtotime($a["date_publication"])); ?></p>
                        <h3><?php echo htmlspecialchars($a["titre"]); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($a["description"])); ?></p>
                        <a href="<?php echo htmlspecialchars($a["lien"]); ?>" target="_blank">Lire l'article</a>
                    </div>
                    <?php } ?>
                </div>
                <?php } ?>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
