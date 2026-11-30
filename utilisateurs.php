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

$requete = $pdo->query("SELECT id, prenom, nom, service, role FROM utilisateurs ORDER BY nom");
$utilisateurs = $requete->fetchAll();
$count = $pdo->query("SELECT COUNT(id) FROM utilisateurs")->fetchColumn();

$requeteAdmin = $pdo->prepare("SELECT COUNT(id) FROM utilisateurs WHERE role = :role");
$requeteAdmin->execute(["role" => "admin"]);
$countadmin = $requeteAdmin->fetchColumn();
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
    <section class=background>
      <?php include "inc/menu.php"; ?>

      <p>Le nombre d'utilisateur : <?php echo $count ?> dont <?php echo $countadmin ?> administrateur</p>

      <a href="ajouter.php">Ajouter un compte</a>
      <p class="margin-u"></p>

        <table>
            <tr>
              <th>Prénom</th>
              <th>Nom</th>
              <th>Service</th>
              <th>Rôle</th>
              <th>Action</th>
            </tr>
            <?php foreach ($utilisateurs as $u) { ?>
            <tr>
              <td><?php echo $u["prenom"]; ?></td>
              <td><?php echo $u["nom"]; ?></td>
              <td><?php echo $u["service"]; ?></td>
              <td><?php echo $u["role"]; ?></td>
              <td>
                <form action="supprimer.php" method="post">
                  <input type="hidden" name="id" value="<?php echo $u["id"]; ?>">
                  <button type="submit" class="bouton-supprimer">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </table>
        <div class="pied-espace2"></div>
      </section>
      <?php include "inc/pied.php"; ?>

    <script src="JS/scripts.js"></script>
    </body>
</html>