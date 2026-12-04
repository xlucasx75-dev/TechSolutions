<?php
session_start();
include "inc/infos.php";
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Services</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Nos services</h1>
                <p>Notre équipe est à votre service.</p>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <div class="cartes cartes-2">
                    <div class="carte">
                        <h3>Développement logiciel</h3>
                        <p>Responsable de la création et de la maintenance des logiciels sur mesure pour les clients.</p>
                    </div>
                    <div class="carte">
                        <h3>Gestion des infrastructures systèmes et réseau</h3>
                        <p>Chargé de la mise en place et de l'entretien des infrastructures informatiques, incluant les réseaux et les serveurs.</p>
                    </div>
                    <div class="carte">
                        <h3>Design UX/UI</h3>
                        <p>Spécialisé dans la conception d'interfaces utilisateur attrayantes et fonctionnelles.</p>
                    </div>
                    <div class="carte">
                        <h3>Support client</h3>
                        <p>Fournit l'assistance technique et le support nécessaire aux clients.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="background">
            <div class="bloc">
                <h2 class="h2">Un projet ?</h2>
                <a class="bouton" href="contacts.php">Nous contacter</a>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
