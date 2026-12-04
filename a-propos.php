<?php
session_start();
include "inc/infos.php";
require "inc/bdd.php";


$requete = $pdo->query("SELECT prenom, nom, service, role, poste FROM utilisateurs ORDER BY CASE WHEN role = 'admin' THEN 1 WHEN poste IS NOT NULL THEN 2 WHEN service = 'Direction' THEN 3 ELSE 4 END, service, nom
");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - À propos</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">À propos</h1>
                <h2 class="h2">Notre histoire</h2>
                <p>TechSolutions est née en 2012 à Brive-la-Gaillarde, dans un petit bureau de la rue des Innovateurs. Martin Durand, développeur passionné, voulait offrir aux entreprises de Corrèze des logiciels sur mesure sans devoir passer par les grandes agences parisiennes.</p>
                <p>Les premiers clients, des commerçants et artisans du bassin de Brive, nous ont fait confiance pour leurs sites et leurs outils de gestion. Très vite, ils nous ont aussi demandé d'installer leurs réseaux, de sécuriser leurs serveurs et de les accompagner au quotidien : c'est ainsi que sont nés nos pôles infrastructures et support client.</p>
                <p>Aujourd'hui, TechSolutions compte 50 collaborateurs répartis dans 7 services, du développement logiciel au design UX/UI, en passant par le marketing et les ressources humaines.</p>
                <p>Nos valeurs n'ont pas changé : la proximité avec nos clients, des solutions simples et fiables, et une équipe qui grandit ensemble.</p>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <h2 class="h2">Notre équipe</h2>
                <div class="cartes">
                    <?php foreach ($utilisateurs as $u) { ?>
                    <div class="carte">
                        <h3><?php echo htmlspecialchars($u["prenom"] . " " . $u["nom"]); ?></h3>
                        <p><?php echo htmlspecialchars($u["service"]); ?><?php if ($u["poste"]) { echo " - " . htmlspecialchars($u["poste"]); } ?></p>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section class="background">
            <div class="bloc">
                <h2 class="h2">Mentions légales</h2>
                <p><strong>Éditeur du site :</strong> TechSolutions SASU, société par actions simplifiée au capital de 50 000 €</p>
                <p><strong>Siège social :</strong> <?php echo $adresse; ?></p>
                <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>
                <p><strong>SIRET :</strong> 512 384 967 00027 · <strong>RCS :</strong> Brive 512 384 967 · <strong>TVA intracommunautaire :</strong> FR 47 512384967</p>
                <p><strong>Directeur de la publication :</strong> Martin Durand, Directeur Général</p>
                <p><strong>Hébergement :</strong> Serveurs internes de TechSolutions, <?php echo $adresse; ?></p>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
