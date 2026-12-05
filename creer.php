<?php
session_start();

// Un client connecté n'a rien à faire ici : retour à son espace client
if (isset($_SESSION["client_id"]) && !isset($_SESSION["id"])) {
    header("Location: espace-client.php");
    exit;
}

// Seul l'administrateur peut créer un compte : la page se protège elle-même
if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
}
// Si on arrive ici sans passer par le formulaire, retour au formulaire
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ajouter.php");
    exit;
}

require "inc/bdd.php";

// 1. Récupérer ce que l'administrateur a tapé dans le formulaire
$prenom = trim($_POST["prenom"]);
$nom = trim($_POST["nom"]);
$service = $_POST["service"];
$motdepasse = $_POST["mot_de_passe"];

// Rôle : seulement "admin" ou "salarie"
$role = ($_POST["role"] === "admin") ? "admin" : "salarie";

// Poste facultatif : vide = NULL
$poste = trim($_POST["poste"]);
if ($poste === "") {
    $poste = null;
}

// Identifiant tel que saisi dans le formulaire
$identifiant = trim($_POST["identifiant"]);

// 2. Cet identifiant est-il déjà pris ?
$requete = $pdo->prepare("SELECT id FROM utilisateurs WHERE identifiant = ?");
$requete->execute([$identifiant]);

if ($requete->fetch()) {
    header("Location: ajouter.php?erreur=" . urlencode($identifiant));
    exit;
}

// 3. Il est libre : on range le compte, avec l'empreinte du mot de passe, et on revient à la liste
$empreinte = password_hash($motdepasse, PASSWORD_DEFAULT);
$requete = $pdo->prepare("INSERT INTO utilisateurs (identifiant, mot_de_passe, prenom, nom, service, poste, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
$requete->execute([$identifiant, $empreinte, $prenom, $nom, $service, $poste, $role]);

header("Location: utilisateurs.php");
exit;
