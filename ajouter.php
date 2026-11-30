<?php
session_start();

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
    <section class="background">
      <?php include "inc/menu.php"; ?>
        <div>
        <form class="formulaire" action="creer.php" method="post">
            <p>
                <label class="formulaire-label" for="prenom">Prénom</label><br>
                <input class="formulaire-input" type="text" id="prenom" name="prenom" required>
            </p>
            <p>
                <label class="formulaire-label" for="nom">Nom</label><br>
                <input class="formulaire-input" type="text" id="nom" name="nom" required>
            </p>
            <p>
                <label class="formulaire-label" for="service">Service</label><br>
                <input class="formulaire-input" type="text" id="service" name="service" required>
            </p>
            <p>
                <label class="formulaire-label" for="identifiant">Identifiant</label><br>
                <input class="formulaire-input" type="text" id="identifiant" name="identifiant" required>
            </p>
            <p>
                <label class="formulaire-label" for="mot_de_passe">Mot de passe</label><br>
                <input class="formulaire-input" type="password" id="mot_de_passe" name="mot_de_passe" required>
            </p>
            <p>
                <label class="formulaire-label" for="role">Role</label><br>
                <select id="role" name="role" required>
                    <option value="admin">Admin</option>
                    <option value="salarie">Salarié</option>
                </select>
            </p>
            <button type="submit">Créer le compte</button>
        </form>
        </div>
        <div class="pied-espace3"></div>
        <?php include "inc/pied.php"; ?>
    </section>
    <script src="JS/scripts.js"></script>


    </body>
</html>