<?php
session_start();
include "inc/infos.php";
require "inc/bdd.php";

// Les 3 dernières actualités en date
$dernieres = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Des solutions</h1>
                <h1 class="h1">informatiques simples</h1>
                <h1 class="h1">et fiables.</h1>
                <a class="bouton" href="services.php">Découvrir nos services</a>
                <a class="bouton" href="contacts.php">Nous contacter</a>
            </div>
        </section>


        <section>
            <div class="bloc bloc-large">
                <h2 class="h2">Dernières actualités</h2>
                <div class="cartes">
                    <?php foreach ($dernieres as $a) { ?>
                    <div class="carte">
                        <p><?php echo date("d/m/Y à H:i", strtotime($a["date_publication"])); ?></p>
                        <h3><?php echo htmlspecialchars($a["titre"]); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($a["description"])); ?></p>
                        <a href="<?php echo htmlspecialchars($a["lien"]); ?>" target="_blank">Lire l'article</a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section class=background>
            <div class="bloc">
                <h2 class="h2">A propos</h2>
                <a class="bouton" href="a-propos.php">Découvrir notre histoire</a>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>