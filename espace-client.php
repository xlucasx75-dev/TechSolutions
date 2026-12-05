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

// Formulaire "Supprimer mon compte" : il faut le bon mot de passe
if (isset($_POST["supprimer_mdp"])) {
    if (!password_verify($_POST["supprimer_mdp"], $client["mot_de_passe"])) {
        $erreur = "Mot de passe incorrect : le compte n'a pas été supprimé.";
    } else {
        $suppr = $pdo->prepare("DELETE FROM clients WHERE id = ?");
        $suppr->execute([$client["id"]]);

        // On déconnecte le client et on le renvoie à l'accueil
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

// Formulaire "Modifier mon entreprise"
if (isset($_POST["modifier_entreprise"])) {
    $nomCommercial = ($_POST["entreprise_nom_commercial"] !== "") ? $_POST["entreprise_nom_commercial"] : null;
    $description = ($_POST["entreprise_description"] !== "") ? $_POST["entreprise_description"] : null;

    $maj = $pdo->prepare("UPDATE clients SET entreprise_nom = ?, entreprise_nom_commercial = ?, entreprise_siren = ?, entreprise_siret = ?, entreprise_forme = ?, entreprise_activite = ?, entreprise_numero = ?, entreprise_adresse = ?, entreprise_description = ? WHERE id = ?");
    $maj->execute([$_POST["entreprise_nom"], $nomCommercial, $_POST["entreprise_siren"], $_POST["entreprise_siret"], $_POST["entreprise_forme"], $_POST["entreprise_activite"], $_POST["entreprise_numero"], $_POST["entreprise_adresse"], $description, $client["id"]]);
    $message = "Les informations de votre entreprise ont été modifiées.";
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
                    <div class="carte formulaire-large">
                        <h3>Mon entreprise</h3>
                        <?php if (isset($_GET["modifier"])) { ?>
                        <!-- Mode modification : formulaire pré-rempli -->
                        <form action="espace-client.php" method="post">
                            <input type="hidden" name="modifier_entreprise" value="1">
                            <p>
                                <label class="formulaire-label" for="entreprise_nom">Raison sociale</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_nom" name="entreprise_nom" maxlength="100" required value="<?php echo htmlspecialchars($client["entreprise_nom"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_nom_commercial">Nom commercial (facultatif)</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_nom_commercial" name="entreprise_nom_commercial" maxlength="100" value="<?php echo htmlspecialchars($client["entreprise_nom_commercial"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_forme">Forme juridique</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_forme" name="entreprise_forme" maxlength="50" required value="<?php echo htmlspecialchars($client["entreprise_forme"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_activite">Activité</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_activite" name="entreprise_activite" maxlength="100" required value="<?php echo htmlspecialchars($client["entreprise_activite"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_siren">SIREN</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_siren" name="entreprise_siren" maxlength="9" required value="<?php echo htmlspecialchars($client["entreprise_siren"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_siret">SIRET</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_siret" name="entreprise_siret" maxlength="14" required value="<?php echo htmlspecialchars($client["entreprise_siret"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_numero">Numéro de téléphone</label><br>
                                <input class="formulaire-input" type="tel" id="entreprise_numero" name="entreprise_numero" maxlength="20" required value="<?php echo htmlspecialchars($client["entreprise_numero"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_adresse">Adresse</label><br>
                                <input class="formulaire-input" type="text" id="entreprise_adresse" name="entreprise_adresse" maxlength="200" required value="<?php echo htmlspecialchars($client["entreprise_adresse"] ?? ""); ?>">
                            </p>
                            <p>
                                <label class="formulaire-label" for="entreprise_description">Description (facultatif)</label><br>
                                <textarea class="formulaire-input formulaire-texte" id="entreprise_description" name="entreprise_description"><?php echo htmlspecialchars($client["entreprise_description"] ?? ""); ?></textarea>
                            </p>
                            <button class="formulaire-button" type="submit">Enregistrer</button>
                            <a class="bouton" href="espace-client.php">Annuler</a>
                        </form>
                        <?php } else { ?>
                        <!-- Mode affichage -->
                        <p><strong>Raison sociale :</strong> <?php echo htmlspecialchars($client["entreprise_nom"]); ?></p>
                        <?php if ($client["entreprise_nom_commercial"]) { ?><p><strong>Nom commercial :</strong> <?php echo htmlspecialchars($client["entreprise_nom_commercial"]); ?></p><?php } ?>
                        <p><strong>Forme juridique :</strong> <?php echo htmlspecialchars($client["entreprise_forme"]); ?></p>
                        <p><strong>Activité :</strong> <?php echo htmlspecialchars($client["entreprise_activite"]); ?></p>
                        <p><strong>SIREN :</strong> <?php echo htmlspecialchars($client["entreprise_siren"]); ?></p>
                        <p><strong>SIRET :</strong> <?php echo htmlspecialchars($client["entreprise_siret"]); ?></p>
                        <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($client["entreprise_numero"]); ?></p>
                        <p><strong>Adresse :</strong> <?php echo htmlspecialchars($client["entreprise_adresse"]); ?></p>
                        <?php if ($client["entreprise_description"]) { ?><p><strong>Description :</strong> <?php echo nl2br(htmlspecialchars($client["entreprise_description"])); ?></p><?php } ?>
                        <a class="bouton" href="espace-client.php?modifier=1">Modifier les infos</a>
                        <?php } ?>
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

                <div class="carte formulaire-large margin">
                    <h3>Supprimer mon compte</h3>
                    <p>Attention : la suppression est définitive.</p>
                    <form action="espace-client.php" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer votre compte ? Cette action est définitive.');">
                        <p>
                            <label class="formulaire-label" for="supprimer_mdp">Mot de passe pour confirmer</label><br>
                            <input class="formulaire-input" type="password" id="supprimer_mdp" name="supprimer_mdp" required>
                        </p>
                        <button class="bouton-supprimer" type="submit">Supprimer mon compte</button>
                    </form>
                </div>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
