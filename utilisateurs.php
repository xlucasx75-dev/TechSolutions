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
require "inc/bdd.php";

// Même ordre que dans À propos : admin, puis personne avec un poste, puis Direction, puis services A -> Z, puis nom
$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY CASE WHEN role = 'admin' THEN 1 WHEN poste IS NOT NULL THEN 2 WHEN service = 'Direction' THEN 3 ELSE 4 END, service, nom");
$utilisateurs = $requete->fetchAll();

// Chiffres pour les 3 cartes du haut
$count = $pdo->query("SELECT COUNT(id) FROM utilisateurs")->fetchColumn();
$countadmin = $pdo->query("SELECT COUNT(id) FROM utilisateurs WHERE role = 'admin'")->fetchColumn();
$countsalaries = $pdo->query("SELECT COUNT(id) FROM utilisateurs WHERE role = 'salarie'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Gérer les utilisateurs</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Gérer les utilisateurs</h1>
                <a class="bouton" href="espace.php">← Retour à mon espace</a>
                <a class="bouton" href="ajouter.php">+ Ajouter un compte</a>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <div class="cartes">
                    <div class="carte"><h2 class="h2"><?php echo $count; ?></h2><p>utilisateurs</p></div>
                    <div class="carte"><h2 class="h2"><?php echo $countadmin; ?></h2><p>administrateur(s)</p></div>
                    <div class="carte"><h2 class="h2"><?php echo $countsalaries; ?></h2><p>salariés</p></div>
                </div>

                <div class="carte margin">
                    <table class="tableau">
                        <tr>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Service</th>
                            <th>Rôle</th>
                            <th>Action</th>
                        </tr>
                        <?php foreach ($utilisateurs as $u) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($u["prenom"]); ?></td>
                            <td><?php echo htmlspecialchars($u["nom"]); ?></td>
                            <td><?php echo htmlspecialchars($u["service"]); ?></td>
                            <td><?php echo $u["role"] == "admin" ? '<span class="badge">Admin</span>' : 'Salarié'; ?></td>
                            <td>
                                <form action="supprimer.php" method="post">
                                    <input type="hidden" name="id" value="<?php echo $u["id"]; ?>">
                                    <button type="button" class="bouton-supprimer" data-est-soi="<?php echo (int) $u["id"] === (int) $_SESSION["id"] ? "oui" : "non"; ?>">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </section>

        <dialog id="panneau-suppression" aria-labelledby="titre-suppression" aria-describedby="message-suppression" data-impossible="<?php echo isset($_GET["erreur"]) && $_GET["erreur"] === "soi-meme" ? "oui" : "non"; ?>">
            <h2 id="titre-suppression"></h2>
            <p id="message-suppression"></p>
            <button type="button" id="annuler-suppression">Annuler</button>
            <button type="button" id="confirmer-suppression" class="bouton-supprimer">Supprimer</button>
        </dialog>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
    </body>
</html>
