<?php
session_start();
require "inc/bdd.php";

// 0. Si on arrive ici sans passer par le formulaire, retour à la connexion
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// 1. Récupérer ce que la personne a tapé dans le formulaire
$identifiant = $_POST["identifiant"];
$motdepasse = $_POST["motdepasse"];

// 2. Chercher dans la base le compte qui a cet identifiant
$requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);
$utilisateur = $requete->fetch();

// 3. Si le compte existe et que le mot de passe est le bon : on retient la personne et on l'envoie dans son espace
if ($utilisateur && password_verify($motdepasse, $utilisateur["mot_de_passe"])) {
    $_SESSION["id"] = $utilisateur["id"];
    $_SESSION["prenom"] = $utilisateur["prenom"];
    $_SESSION["nom"] = $utilisateur["nom"];
    $_SESSION["service"] = $utilisateur["service"];
    $_SESSION["role"] = $utilisateur["role"];
    header("Location: espace.php");
    exit;
}

// 4. Sinon : retour sur la page de connexion avec le message d'erreur
header("Location: login.php?erreur=1");
exit;
