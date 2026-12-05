<?php
session_start();
include "inc/infos.php";

// Choix du type de connexion : salarié (par défaut) ou client
$type = "salarie";
if (isset($_GET["type"]) && $_GET["type"] === "client") {
    $type = "client";
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Connexion</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <section class="background">
            <?php include "inc/menu.php"; ?>

            <div class="formulaire">
                <div class="choix">
                    <a href="login.php?type=client" <?php if ($type === "client") { echo 'class="actif"'; } ?>>CLIENTS</a>
                    <a href="login.php" <?php if ($type === "salarie") { echo 'class="actif"'; } ?>>SALARIÉ</a>
                </div>

                <?php if (isset($_GET["erreur"])) { ?>
                    <p class="erreur">Identifiant ou mot de passe incorrect.</p>
                <?php } ?>

                <?php if ($type === "salarie") { ?>
                    <h1>Espace salarié</h1>
                    <form action="verifier.php" method="post">
                        <p>
                            <label class="formulaire-label" for="identifiant">Identifiant</label><br>
                            <input class="formulaire-input" type="text" id="identifiant" name="identifiant" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="motdepasse">Mot de passe</label><br>
                            <input class="formulaire-input" type="password" id="motdepasse" name="motdepasse" required>
                        </p>
                        <button class="formulaire-button" type="submit">Se connecter</button>
                    </form>
                <?php } else { ?>
                    <h1>Espace client</h1>
                    <form action="verifier-client.php" method="post">
                        <p>
                            <label class="formulaire-label" for="email">E-mail</label><br>
                            <input class="formulaire-input" type="email" id="email" name="email" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="motdepasse">Mot de passe</label><br>
                            <input class="formulaire-input" type="password" id="motdepasse" name="motdepasse" required>
                        </p>
                        <button class="formulaire-button" type="submit">Se connecter</button>
                    </form>
                    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte client</a></p>
                <?php } ?>
            </div>

            <div class="pied-login"></div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
