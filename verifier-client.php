<?php
session_start();
require "inc/bdd.php";

// Si on arrive ici sans passer par le formulaire, retour à la connexion client
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php?type=client");
    exit;
}

// 1. Ce que le client a tapé
$email = $_POST["email"];
$motdepasse = $_POST["motdepasse"];

// 2. Chercher le client qui a cet e-mail
$requete = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$requete->execute([$email]);
$client = $requete->fetch();

// 3. Bon e-mail + bon mot de passe : on retient le client et on l'envoie dans son espace
if ($client && password_verify($motdepasse, $client["mot_de_passe"])) {
    $_SESSION["client_id"] = $client["id"];
    header("Location: espace-client.php");
    exit;
}

// 4. Sinon : retour sur la connexion client avec le message d'erreur
header("Location: login.php?type=client&erreur=1");
exit;
