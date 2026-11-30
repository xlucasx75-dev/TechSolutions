<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="images/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; include "inc/infos.php";?>

        <h1>CONTACTS</h1>
        <h2>Nos coordonnées</h2>
        <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
        <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>

    <script src="JS/scripts.js"></script>
    </body>
</html>