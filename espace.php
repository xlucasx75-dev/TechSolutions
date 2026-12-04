<?php
session_start();

// Page réservée aux personnes connectées
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

$estAdmin = ($_SESSION["role"] == "admin");

// Rôle et service relus dans la base (à jour même si on était déjà connecté)
$moi = $pdo->prepare("SELECT role, service FROM utilisateurs WHERE id = ?");
$moi->execute([$_SESSION["id"]]);
$moi = $moi->fetch();
$voitMessages = ($moi["role"] == "admin" || $moi["service"] == "Support client");

if ($estAdmin) {
    // Admin : nombre de comptes pour la carte "Gérer les utilisateurs"
    $nbUtilisateurs = $pdo->query("SELECT COUNT(id) FROM utilisateurs")->fetchColumn();
} else {
    // Salarié : les collègues de son service
    $requete = $pdo->prepare("SELECT prenom, nom FROM utilisateurs WHERE service = ? AND id != ? ORDER BY nom");
    $requete->execute([$_SESSION["service"], $_SESSION["id"]]);
    $collegues = $requete->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Mon espace</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Mon espace</h1>
                <p>Bonjour <?php echo htmlspecialchars($_SESSION["prenom"] . " " . $_SESSION["nom"]); ?> !</p>
                <span class="badge"><?php echo $estAdmin ? "Administrateur" : "Salarié"; ?></span>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <div class="cartes">
                    <!-- Carte profil : pour tout le monde -->
                    <div class="carte">
                        <h3>Mon profil</h3>
                        <p><strong>Prénom :</strong> <?php echo htmlspecialchars($_SESSION["prenom"]); ?></p>
                        <p><strong>Nom :</strong> <?php echo htmlspecialchars($_SESSION["nom"]); ?></p>
                        <p><strong>Service :</strong> <?php echo htmlspecialchars($_SESSION["service"]); ?></p>
                    </div>

                    <?php if ($estAdmin) { ?>
                        <!-- Admin : accès à la gestion -->
                        <a class="carte tuile" href="utilisateurs.php">
                            <h3>Gérer les utilisateurs</h3>
                            <p><?php echo $nbUtilisateurs; ?> comptes. Ajouter ou supprimer un compte.</p>
                        </a>
                        <a class="carte tuile" href="gerer-actualites.php">
                            <h3>Gérer les actualités</h3>
                            <p>Publier, modifier ou retirer une actualité.</p>
                        </a>
                    <?php } else { ?>
                        <!-- Salarié : son service -->
                        <div class="carte">
                            <h3>Mon service : <?php echo htmlspecialchars($_SESSION["service"]); ?></h3>
                            <p><?php echo count($collegues); ?> collègue(s) :</p>
                            <ul>
                                <?php foreach ($collegues as $c) { ?>
                                <li><?php echo htmlspecialchars($c["prenom"] . " " . $c["nom"]); ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } ?>

                    <?php if ($voitMessages) { ?>
                        <!-- Admin et Support client : messages du formulaire de contact -->
                        <a class="carte tuile" href="messages.php">
                            <h3>Messages reçus</h3>
                            <p>Lire les messages envoyés depuis le formulaire de contact.</p>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
