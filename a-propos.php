<?php
session_start();
require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="images/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <h1>A PROPOS</h1>

        <h2>NOTRE HISTOIRE</h2>

        <h2>NOTRE EQUIPE</h2>
        <ul>
            <?php foreach ($utilisateurs as $u) { ?>
            <li><?php echo htmlspecialchars($u["prenom"] . " " . $u["nom"] . ", " . $u["service"], ENT_QUOTES, "UTF-8"); ?></li>
            <?php } ?>
        </ul>
            

    <script src="JS/scripts.js"></script>
    </body>
</html>