<?php
session_start();
include "inc/infos.php";

$confirmation = "";

// Le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "inc/bdd.php";

    $requete = $pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
    $requete->execute([$_POST["nom"], $_POST["email"], $_POST["message"]]);

    $confirmation = "Merci, votre message a bien été envoyé.";
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Contacts</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Contacts</h1>
                <p>Une question, un projet ? Contactez-nous.</p>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <h2 class="h2">Nos coordonnées</h2>
                <div class="cartes cartes-2">
                    <div class="carte">
                        <h3>Téléphone</h3>
                        <p><?php echo $telephone; ?></p>
                    </div>
                    <div class="carte">
                        <h3>Adresse</h3>
                        <p><?php echo $adresse; ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="background">
            <div class="bloc bloc-large">
                <h2 class="h2">Nous écrire</h2>
                <div class="carte formulaire-large">
                    <?php if ($confirmation) { ?>
                        <p><strong><?php echo $confirmation; ?></strong></p>
                    <?php } ?>

                    <form action="contacts.php" method="post">
                        <p>
                            <label class="formulaire-label" for="nom">Nom</label><br>
                            <input class="formulaire-input" type="text" id="nom" name="nom" maxlength="100" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="email">E-mail</label><br>
                            <input class="formulaire-input" type="email" id="email" name="email" maxlength="150" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="message">Message</label><br>
                            <textarea class="formulaire-input formulaire-texte" id="message" name="message" required></textarea>
                        </p>
                        <button class="formulaire-button" type="submit">Envoyer</button>
                    </form>
                </div>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
