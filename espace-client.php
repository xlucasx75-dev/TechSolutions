<?php
session_start();

// Page réservée aux clients connectés
if (!isset($_SESSION["client_id"])) {
    header("Location: login.php?type=client");
    exit;
}

include "inc/infos.php";
require "inc/bdd.php";

$message = "";
$erreur = "";

// Lire le client connecté dans la base (avant les changements, pour vérifier le mot de passe)
$requete = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$requete->execute([$_SESSION["client_id"]]);
$client = $requete->fetch();

// Formulaire "Changer mon e-mail"
if (isset($_POST["nouvel_email"])) {
    $verif = $pdo->prepare("SELECT id FROM clients WHERE email = ? AND id != ?");
    $verif->execute([$_POST["nouvel_email"], $client["id"]]);

    if ($verif->fetch()) {
        $erreur = "Cette adresse e-mail est déjà utilisée.";
    } else {
        $maj = $pdo->prepare("UPDATE clients SET email = ? WHERE id = ?");
        $maj->execute([$_POST["nouvel_email"], $client["id"]]);
        $message = "Votre adresse e-mail a été modifiée.";
    }
}

// Formulaire "Changer mon mot de passe"
if (isset($_POST["nouveau_mdp"])) {
    if (!password_verify($_POST["ancien_mdp"], $client["mot_de_passe"])) {
        $erreur = "Mot de passe actuel incorrect.";
    } else {
        $maj = $pdo->prepare("UPDATE clients SET mot_de_passe = ? WHERE id = ?");
        $maj->execute([password_hash($_POST["nouveau_mdp"], PASSWORD_DEFAULT), $client["id"]]);
        $message = "Votre mot de passe a été modifié.";
    }
}

// Relire le client pour afficher les infos à jour
$requete->execute([$_SESSION["client_id"]]);
$client = $requete->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Mon espace</h1>
                <p>Bonjour <?php echo htmlspecialchars($client["prenom"] . " " . $client["nom"]); ?> !</p>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <?php if ($message) { ?><p class="succes"><?php echo $message; ?></p><?php } ?>
                <?php if ($erreur) { ?><p class="erreur"><?php echo $erreur; ?></p><?php } ?>

                <div class="cartes cartes-2">
                    <div class="carte">
                        <h3>Mes informations</h3>
                        <p><strong>Prénom :</strong> <?php echo htmlspecialchars($client["prenom"]); ?></p>
                        <p><strong>Nom :</strong> <?php echo htmlspecialchars($client["nom"]); ?></p>
                        <p><strong>E-mail :</strong> <?php echo htmlspecialchars($client["email"]); ?></p>
                    </div>

                    <?php if ($client["entreprise"] == 1) { ?>
                    <div class="carte">
                        <h3>Mon entreprise</h3>
                        <p><strong>Nom :</strong> <?php echo htmlspecialchars($client["entreprise_nom"]); ?></p>
                        <p><strong>SIRET :</strong> <?php echo htmlspecialchars($client["entreprise_siret"]); ?></p>
                        <p><strong>Adresse :</strong> <?php echo htmlspecialchars($client["entreprise_adresse"]); ?></p>
                    </div>
                    <?php } ?>

                    <div class="carte formulaire-large">
                        <h3>Changer mon e-mail</h3>
                        <form action="espace-client.php" method="post">
                            <p>
                                <label class="formulaire-label" for="nouvel_email">Nouvel e-mail</label><br>
                                <input class="formulaire-input" type="email" id="nouvel_email" name="nouvel_email" maxlength="150" required>
                            </p>
                            <button class="formulaire-button" type="submit">Modifier</button>
                        </form>
                    </div>

                    <div class="carte formulaire-large">
                        <h3>Changer mon mot de passe</h3>
                        <form action="espace-client.php" method="post">
                            <p>
                                <label class="formulaire-label" for="ancien_mdp">Mot de passe actuel</label><br>
                                <input class="formulaire-input" type="password" id="ancien_mdp" name="ancien_mdp" required>
                            </p>
                            <p>
                                <label class="formulaire-label" for="nouveau_mdp">Nouveau mot de passe</label><br>
                                <input class="formulaire-input" type="password" id="nouveau_mdp" name="nouveau_mdp" minlength="8" required>
                            </p>
                            <button class="formulaire-button" type="submit">Modifier</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
