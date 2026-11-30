<?php
session_start();

// Page réservée aux personnes connectées
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

include "inc/infos.php";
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
        <section style="background-image: url(Images/index-a.png)">
            <?php include "inc/menu.php"; ?>
        
            <h1>Mon Espace</h1>
            <p>Bonjour <?php echo $_SESSION["prenom"] . " " . $_SESSION["nom"]; ?> !</p>

            <p class=margin>Service : <?php echo $_SESSION["service"]; ?></p>
            <p>Rôle : <?php echo $_SESSION["role"]; ?></p>

            <?php if ($_SESSION["role"] == "admin") { ?>
            <p class="margin"><a href="utilisateurs.php">Gérer les utilisateurs</a></p>
            <?php } ?>

            <div class="pied-espace"></div>
                <?php include "inc/pied.php"; ?>
        </section>

    <script src="JS/scripts.js"></script>
  </body>
</html>