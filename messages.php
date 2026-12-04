<?php
session_start();

// Page réservée aux personnes connectées...
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
include "inc/infos.php";
require "inc/bdd.php";

// ... et, parmi elles, à l'administrateur et au service Support client (relus dans la base)
$moi = $pdo->prepare("SELECT role, service FROM utilisateurs WHERE id = ?");
$moi->execute([$_SESSION["id"]]);
$moi = $moi->fetch();
if ($moi["role"] != "admin" && $moi["service"] != "Support client") {
    header("Location: espace.php");
    exit;
}

// Tous les messages du formulaire de contact, le plus récent en premier
$messages = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Messages reçus</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body class="page-courte">
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Messages reçus</h1>
                <p><?php echo count($messages); ?> message(s) envoyé(s) depuis le formulaire de contact.</p>
                <a class="bouton" href="espace.php">← Retour à mon espace</a>
            </div>
        </section>

        <section class="remplir">
            <div class="bloc bloc-large">
                <?php if (count($messages) == 0) { ?>
                    <p>Aucun message pour le moment.</p>
                <?php } else { ?>
                <div class="cartes">
                    <?php foreach ($messages as $m) { ?>
                    <div class="carte">
                        <p><?php echo date("d/m/Y à H:i", strtotime($m["date_envoi"])); ?></p>
                        <h3><?php echo htmlspecialchars($m["nom"]); ?></h3>
                        <p><a href="mailto:<?php echo htmlspecialchars($m["email"]); ?>"><?php echo htmlspecialchars($m["email"]); ?></a></p>
                        <p><?php echo nl2br(htmlspecialchars($m["message"])); ?></p>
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
