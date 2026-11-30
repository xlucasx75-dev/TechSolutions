<?php session_start(); ?>
<?php include "inc/infos.php"?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="images/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <section class="background">
            <?php include "inc/menu.php"; ?>

            <form class="formulaire" action="verifier.php" method="post">
                <p>
                    <label class="formulaire-label" for="identifiant">Identifiant</label><br>
                    <input class="formulaire-input" type="text" id="identifiant" name="identifiant" required>
                </p>
                <p>
                    <label class="formulaire-label" for="motdepasse">Mot de passe</label><br>
                    <input class="formulaire-input" type="password" id="motdepasse" name="motdepasse" required>
                </p>
                <p>
                    <button class="formulaire-button" type="submit">Se connecter</button>
                </p>
            </form>

            <div class="pied-login"></div>
        </section>

        <?php include "inc/pied.php"; ?>
    <script src="JS/scripts.js"></script>
    </body>
</html>