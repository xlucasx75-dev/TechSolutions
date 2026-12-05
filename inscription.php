<?php
session_start();
include "inc/infos.php";

$erreur = "";

// Le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "inc/bdd.php";

    // Cet e-mail a-t-il déjà un compte ?
    $verif = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
    $verif->execute([$_POST["email"]]);

    if ($verif->fetch()) {
        $erreur = "Un compte existe déjà avec cette adresse e-mail.";
    } else {
        // Entreprise : case cochée = 1, sinon 0 (et pas d'infos entreprise)
        $entreprise = isset($_POST["entreprise"]) ? 1 : 0;
        $entrepriseNom = $entreprise ? $_POST["entreprise_nom"] : null;
        $entrepriseSiret = $entreprise ? $_POST["entreprise_siret"] : null;
        $entrepriseAdresse = $entreprise ? $_POST["entreprise_adresse"] : null;
        $entrepriseNomCommercial = ($entreprise && $_POST["entreprise_nom_commercial"] !== "") ? $_POST["entreprise_nom_commercial"] : null;
        $entrepriseSiren = $entreprise ? $_POST["entreprise_siren"] : null;
        $entrepriseForme = $entreprise ? $_POST["entreprise_forme"] : null;
        $entrepriseActivite = $entreprise ? $_POST["entreprise_activite"] : null;
        $entrepriseNumero = $entreprise ? $_POST["entreprise_numero"] : null;
        $entrepriseDescription = ($entreprise && $_POST["entreprise_description"] !== "") ? $_POST["entreprise_description"] : null;

        $requete = $pdo->prepare("INSERT INTO clients (email, mot_de_passe, prenom, nom, entreprise, entreprise_nom, entreprise_nom_commercial, entreprise_siren, entreprise_siret, entreprise_forme, entreprise_activite, entreprise_numero, entreprise_adresse, entreprise_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $requete->execute([$_POST["email"], password_hash($_POST["motdepasse"], PASSWORD_DEFAULT), $_POST["prenom"], $_POST["nom"], $entreprise, $entrepriseNom, $entrepriseNomCommercial, $entrepriseSiren, $entrepriseSiret, $entrepriseForme, $entrepriseActivite, $entrepriseNumero, $entrepriseAdresse, $entrepriseDescription]);

        // Le client est connecté directement et arrive dans son espace
        $_SESSION["client_id"] = $pdo->lastInsertId();
        header("Location: espace-client.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>TechSolutions - Créer un compte client</title>
        <link rel="stylesheet" href="CSS/styles.css">
        <link rel="icon" type="image/png" href="Images/TechSolutions.png">
    </head>
    <body>
        <?php include "inc/menu.php"; ?>

        <section class="background">
            <div class="bloc">
                <h1 class="h1">Créer un compte client</h1>
                <p>Déjà client ? <a class="bouton" href="login.php?type=client">Se connecter</a></p>
            </div>
        </section>

        <section>
            <div class="bloc bloc-large">
                <?php if ($erreur) { ?><p class="erreur"><?php echo $erreur; ?></p><?php } ?>

                <form class="carte formulaire-large" action="inscription.php" method="post">
                    <h2 class="h2">Mes informations</h2>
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
                            <label class="formulaire-label" for="email">E-mail</label><br>
                            <input class="formulaire-input" type="email" id="email" name="email" maxlength="150" required>
                        </p>
                        <p>
                            <label class="formulaire-label" for="motdepasse">Mot de passe (8 caractères minimum)</label><br>
                            <input class="formulaire-input" type="password" id="motdepasse" name="motdepasse" minlength="8" required>
                        </p>
                    </div>

                    <h2 class="h2">Mon entreprise</h2>
                    <p>
                        <input type="checkbox" id="entreprise" name="entreprise" value="1">
                        <label class="formulaire-label" for="entreprise">J'ai une entreprise</label>
                    </p>
                    <div class="cartes cartes-2">
                        <p>
                            <label class="formulaire-label" for="entreprise_nom">Raison sociale</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_nom" name="entreprise_nom" disabled maxlength="100">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_nom_commercial">Nom commercial (facultatif)</label><br>
                            <input class="formulaire-input champ-entreprise" type="text" id="entreprise_nom_commercial" name="entreprise_nom_commercial" disabled maxlength="100">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_siren">SIREN (9 chiffres)</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_siren" name="entreprise_siren" disabled maxlength="9">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_siret">SIRET (14 chiffres)</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_siret" name="entreprise_siret" disabled maxlength="14">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_forme">Forme juridique</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_forme" name="entreprise_forme" disabled maxlength="50" placeholder="ex. SARL, SAS, EI">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_activite">Activité</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_activite" name="entreprise_activite" disabled maxlength="100" placeholder="ex. Boulangerie">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_numero">Numéro de téléphone de l'entreprise</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="tel" id="entreprise_numero" name="entreprise_numero" disabled maxlength="20">
                        </p>
                        <p>
                            <label class="formulaire-label" for="entreprise_adresse">Adresse de l'entreprise</label><br>
                            <input class="formulaire-input champ-entreprise obligatoire" type="text" id="entreprise_adresse" name="entreprise_adresse" disabled maxlength="200">
                        </p>
                    </div>
                    <p>
                        <label class="formulaire-label" for="entreprise_description">Description (facultatif)</label><br>
                        <textarea class="formulaire-input formulaire-texte champ-entreprise" id="entreprise_description" name="entreprise_description" disabled></textarea>
                    </p>

                    <button class="formulaire-button" type="submit">Créer mon compte</button>
                </form>
            </div>
        </section>

        <?php include "inc/pied.php"; ?>

        <script src="JS/scripts.js"></script>
        <script>
            // La case "J'ai une entreprise" active ou désactive les champs de l'entreprise
            const caseEntreprise = document.querySelector("#entreprise");
            const champsEntreprise = document.querySelectorAll(".champ-entreprise");

            caseEntreprise.addEventListener("change", function () {
                champsEntreprise.forEach(function (champ) {
                    champ.disabled = !caseEntreprise.checked; // grisé si la case n'est pas cochée
                    champ.required = caseEntreprise.checked && champ.classList.contains("obligatoire"); // obligatoire si la case est cochée (sauf champs facultatifs)
                });
            });
        </script>
    </body>
</html>
