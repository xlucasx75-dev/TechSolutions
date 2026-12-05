<?php
session_start();

// Un client connecté n'a rien à faire ici : retour à son espace client
if (isset($_SESSION["client_id"]) && !isset($_SESSION["id"])) {
    header("Location: espace-client.php");
    exit;
}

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

// Les 7 services de l'entreprise
$services = ["Direction", "Développement logiciel", "Gestion des infrastructures systèmes et réseau", "Design UX/UI", "Marketing et vente", "Support client", "Ressources humaines et administration"];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Ajouter un compte</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Ajouter un compte</h1>
                <a class="bouton" href="utilisateurs.php">← Retour à Gérer les utilisateurs</a>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <?php if (isset($_GET["erreur"])) { ?>
                    <p class="erreur">Un compte avec l'identifiant « <?php echo htmlspecialchars($_GET["erreur"]); ?> » existe déjà : le compte n'a pas été créé.</p>
                <?php } ?>

                <form class="carte formulaire-large" action="creer.php" method="post">
                    <div class="cartes cartes-2">
                        <p>
                            <label class="formulaire-label" for="prenom">Prénom</label><br>
                            <input class="formulaire-input" type="text" id="prenom" name="prenom" maxlength="50" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="nom">Nom</label><br>
                            <input class="formulaire-input" type="text" id="nom" name="nom" maxlength="50" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="service">Service</label><br>
                            <select class="formulaire-input" id="service" name="service" required>
                                <?php foreach ($services as $s) { ?>
                                <option value="<?php echo $s; ?>"><?php echo $s; ?></option>
                                <?php } ?>
                            </select>
                        </p>
                        <p>
                            <label class="formulaire-label" for="poste">Poste (facultatif)</label><br>
                            <input class="formulaire-input" type="text" id="poste" name="poste" maxlength="50" placeholder="ex. Directeur Général">
                        </p>
                        <p>
                            <label class="formulaire-label" for="identifiant">Identifiant</label><br>
                            <input class="formulaire-input" type="text" id="identifiant" name="identifiant" maxlength="30" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="role">Rôle</label><br>
                            <select class="formulaire-input" id="role" name="role" required>
                                <option value="salarie">Salarié</option>
                                <option value="admin">Admin</option>
                            </select>
                        </p>
                        <p>
                            <label class="formulaire-label" for="mot_de_passe">Mot de passe</label><br>
                            <input class="formulaire-input" type="password" id="mot_de_passe" name="mot_de_passe" required>
                        </p>
                    </div>
                    <button class="formulaire-button" type="submit">Créer le compte</button>
                </form>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
